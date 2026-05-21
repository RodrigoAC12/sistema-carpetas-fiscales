<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class PrestamoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = PrestamoDatabase::connect();
    }

    public function all(array $filters = []): array
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = $this->baseSelect() . " {$where} ORDER BY p.fecha_prestamo DESC, p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function active(): array
    {
        return $this->all(['estado_prestamo' => 'ACTIVO']);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare($this->baseSelect() . ' WHERE p.id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function activeByCarpeta(int $carpetaId): ?array
    {
        $stmt = $this->db->prepare($this->baseSelect() . ' WHERE p.carpeta_id = :carpeta_id AND p.estado_prestamo = "ACTIVO"');
        $stmt->execute([':carpeta_id' => $carpetaId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findCarpetaById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre,
                    d.codigo AS despacho_codigo, d.nombre AS despacho_nombre
             FROM carpetas c
             INNER JOIN fiscalias f ON f.id = c.fiscalia_id
             INNER JOIN despachos d ON d.id = c.despacho_id
             WHERE c.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findCarpetaByNumero(string $numero): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre,
                    d.codigo AS despacho_codigo, d.nombre AS despacho_nombre
             FROM carpetas c
             INNER JOIN fiscalias f ON f.id = c.fiscalia_id
             INNER JOIN despachos d ON d.id = c.despacho_id
             WHERE c.numero_carpeta_fiscal = :numero'
        );
        $stmt->execute([':numero' => $numero]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function fiscaliaActiva(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM fiscalias WHERE id = :id AND estado = 1');
        $stmt->execute([':id' => $id]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO prestamos (
                carpeta_id, fiscalia_solicitante_id, solicitante, fecha_prestamo,
                motivo_prestamo, estado_prestamo
             ) VALUES (
                :carpeta_id, :fiscalia_solicitante_id, :solicitante, :fecha_prestamo,
                :motivo_prestamo, "ACTIVO"
             )'
        );
        $stmt->execute([
            ':carpeta_id' => $data['carpeta_id'],
            ':fiscalia_solicitante_id' => $data['fiscalia_solicitante_id'],
            ':solicitante' => $data['solicitante'],
            ':fecha_prestamo' => $data['fecha_prestamo'],
            ':motivo_prestamo' => $data['motivo_prestamo'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function markReturned(int $id, string $fechaDevolucion, string $observacion): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE prestamos
             SET estado_prestamo = "DEVUELTO",
                 fecha_devolucion = :fecha_devolucion,
                 observacion_devolucion = :observacion_devolucion
             WHERE id = :id AND estado_prestamo = "ACTIVO"'
        );

        return $stmt->execute([
            ':fecha_devolucion' => $fechaDevolucion,
            ':observacion_devolucion' => $observacion,
            ':id' => $id,
        ]);
    }

    public function updateCarpetaEstado(int $carpetaId, string $estado): bool
    {
        $stmt = $this->db->prepare('UPDATE carpetas SET estado_archivo = :estado WHERE id = :id');
        return $stmt->execute([':estado' => $estado, ':id' => $carpetaId]);
    }

    public function registerMovimiento(
        int $carpetaId,
        string $tipo,
        ?string $estadoAnterior,
        string $estadoNuevo,
        string $descripcion,
        string $usuario
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO movimientos (
                carpeta_id, tipo_movimiento, estado_anterior, estado_nuevo, descripcion, usuario_responsable
             ) VALUES (
                :carpeta_id, :tipo_movimiento, :estado_anterior, :estado_nuevo, :descripcion, :usuario_responsable
             )'
        );
        $stmt->execute([
            ':carpeta_id' => $carpetaId,
            ':tipo_movimiento' => $tipo,
            ':estado_anterior' => $estadoAnterior,
            ':estado_nuevo' => $estadoNuevo,
            ':descripcion' => $descripcion,
            ':usuario_responsable' => $usuario,
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function transaction(callable $callback): mixed
    {
        $this->db->beginTransaction();
        try {
            $result = $callback();
            $this->db->commit();
            return $result;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    private function baseSelect(): string
    {
        return 'SELECT p.*,
                       DATEDIFF(CURDATE(), p.fecha_prestamo) AS dias_transcurridos,
                       CASE
                         WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) <= 3 THEN "VERDE"
                         WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) BETWEEN 4 AND 5 THEN "AMARILLO"
                         WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) BETWEEN 6 AND 9 THEN "NARANJA"
                         ELSE "ROJO"
                       END AS alerta_color,
                       c.numero_carpeta_fiscal, c.imputado, c.agraviado, c.delito,
                       c.estado_archivo, c.correo_electronico,
                       fs.codigo AS fiscalia_solicitante_codigo,
                       fs.nombre AS fiscalia_solicitante_nombre
                FROM prestamos p
                INNER JOIN carpetas c ON c.id = p.carpeta_id
                INNER JOIN fiscalias fs ON fs.id = p.fiscalia_solicitante_id';
    }

    private function buildFilters(array $filters): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['estado_prestamo'])) {
            $where[] = 'p.estado_prestamo = :estado_prestamo';
            $params[':estado_prestamo'] = strtoupper(trim((string)$filters['estado_prestamo']));
        }

        if (!empty($filters['solicitante'])) {
            $where[] = 'p.solicitante LIKE :solicitante';
            $params[':solicitante'] = '%' . trim((string)$filters['solicitante']) . '%';
        }

        if (!empty($filters['numero'])) {
            $where[] = 'c.numero_carpeta_fiscal LIKE :numero';
            $params[':numero'] = '%' . trim((string)$filters['numero']) . '%';
        }

        if (!empty($filters['fecha_desde'])) {
            $where[] = 'p.fecha_prestamo >= :fecha_desde';
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }

        if (!empty($filters['fecha_hasta'])) {
            $where[] = 'p.fecha_prestamo <= :fecha_hasta';
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }
}
