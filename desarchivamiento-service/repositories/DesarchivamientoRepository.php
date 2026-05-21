<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class DesarchivamientoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DesarchivamientoDatabase::connect();
    }

    public function all(array $filters = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['numero'])) {
            $where[] = 'c.numero_carpeta_fiscal LIKE :numero';
            $params[':numero'] = '%' . trim((string)$filters['numero']) . '%';
        }

        if (!empty($filters['solicitante'])) {
            $where[] = 'da.solicitante LIKE :solicitante';
            $params[':solicitante'] = '%' . trim((string)$filters['solicitante']) . '%';
        }

        if (!empty($filters['fecha_desde'])) {
            $where[] = 'da.fecha_desarchivamiento >= :fecha_desde';
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }

        if (!empty($filters['fecha_hasta'])) {
            $where[] = 'da.fecha_desarchivamiento <= :fecha_hasta';
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }

        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare(
            "SELECT da.*, c.numero_carpeta_fiscal, c.imputado, c.agraviado, c.delito,
                    c.estado_archivo, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre,
                    d.codigo AS despacho_codigo, d.nombre AS despacho_nombre
             FROM desarchivamientos da
             INNER JOIN carpetas c ON c.id = da.carpeta_id
             INNER JOIN fiscalias f ON f.id = c.fiscalia_id
             INNER JOIN despachos d ON d.id = c.despacho_id
             {$sqlWhere}
             ORDER BY da.fecha_desarchivamiento DESC, da.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function byCarpeta(int $carpetaId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM desarchivamientos
             WHERE carpeta_id = :carpeta_id
             ORDER BY fecha_desarchivamiento DESC, id DESC'
        );
        $stmt->execute([':carpeta_id' => $carpetaId]);

        return $stmt->fetchAll();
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

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO desarchivamientos (
                carpeta_id, fecha_desarchivamiento, motivo, solicitante, observacion
             ) VALUES (
                :carpeta_id, :fecha_desarchivamiento, :motivo, :solicitante, :observacion
             )'
        );
        $stmt->execute([
            ':carpeta_id' => $data['carpeta_id'],
            ':fecha_desarchivamiento' => $data['fecha_desarchivamiento'],
            ':motivo' => $data['motivo'],
            ':solicitante' => $data['solicitante'],
            ':observacion' => $data['observacion'],
        ]);

        return (int)$this->db->lastInsertId();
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
}
