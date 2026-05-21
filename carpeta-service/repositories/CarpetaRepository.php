<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class CarpetaRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = CarpetaDatabase::connect();
    }

    public function all(array $filters = []): array
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = "SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre,
                       d.codigo AS despacho_codigo, d.nombre AS despacho_nombre
                FROM carpetas c
                INNER JOIN fiscalias f ON f.id = c.fiscalia_id
                INNER JOIN despachos d ON d.id = c.despacho_id
                {$where}
                ORDER BY c.fecha_registro DESC, c.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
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

    public function findByNumero(string $numero): ?array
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
            'INSERT INTO carpetas (
                numero_carpeta_fiscal, imputado, agraviado, delito, fiscalia_id, despacho_id,
                fiscal_responsable, folios, estado_documental, correo_electronico, estado_archivo
             ) VALUES (
                :numero_carpeta_fiscal, :imputado, :agraviado, :delito, :fiscalia_id, :despacho_id,
                :fiscal_responsable, :folios, :estado_documental, :correo_electronico, "ARCHIVO_CENTRAL"
             )'
        );
        $stmt->execute([
            ':numero_carpeta_fiscal' => $data['numero_carpeta_fiscal'],
            ':imputado' => $data['imputado'],
            ':agraviado' => $data['agraviado'],
            ':delito' => $data['delito'],
            ':fiscalia_id' => $data['fiscalia_id'],
            ':despacho_id' => $data['despacho_id'],
            ':fiscal_responsable' => $data['fiscal_responsable'],
            ':folios' => $data['folios'],
            ':estado_documental' => $data['estado_documental'],
            ':correo_electronico' => $data['correo_electronico'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE carpetas SET
                numero_carpeta_fiscal = :numero_carpeta_fiscal,
                imputado = :imputado,
                agraviado = :agraviado,
                delito = :delito,
                fiscalia_id = :fiscalia_id,
                despacho_id = :despacho_id,
                fiscal_responsable = :fiscal_responsable,
                folios = :folios,
                estado_documental = :estado_documental,
                correo_electronico = :correo_electronico
             WHERE id = :id'
        );

        return $stmt->execute([
            ':numero_carpeta_fiscal' => $data['numero_carpeta_fiscal'],
            ':imputado' => $data['imputado'],
            ':agraviado' => $data['agraviado'],
            ':delito' => $data['delito'],
            ':fiscalia_id' => $data['fiscalia_id'],
            ':despacho_id' => $data['despacho_id'],
            ':fiscal_responsable' => $data['fiscal_responsable'],
            ':folios' => $data['folios'],
            ':estado_documental' => $data['estado_documental'],
            ':correo_electronico' => $data['correo_electronico'],
            ':id' => $id,
        ]);
    }

    public function updateEstado(int $id, string $estado): bool
    {
        $stmt = $this->db->prepare('UPDATE carpetas SET estado_archivo = :estado WHERE id = :id');
        return $stmt->execute([':estado' => $estado, ':id' => $id]);
    }

    public function fiscaliaActiva(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM fiscalias WHERE id = :id AND estado = 1');
        $stmt->execute([':id' => $id]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function despachoActivo(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM despachos WHERE id = :id AND estado = 1');
        $stmt->execute([':id' => $id]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function despachoBelongsToFiscalia(int $despachoId, int $fiscaliaId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM despachos
             WHERE id = :despacho_id AND fiscalia_id = :fiscalia_id AND estado = 1'
        );
        $stmt->execute([':despacho_id' => $despachoId, ':fiscalia_id' => $fiscaliaId]);

        return (int)$stmt->fetchColumn() > 0;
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

    private function buildFilters(array $filters): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['numero'])) {
            $where[] = 'c.numero_carpeta_fiscal LIKE :numero';
            $params[':numero'] = '%' . trim((string)$filters['numero']) . '%';
        }

        if (!empty($filters['fiscalia_id'])) {
            $where[] = 'c.fiscalia_id = :fiscalia_id';
            $params[':fiscalia_id'] = (int)$filters['fiscalia_id'];
        }

        if (!empty($filters['despacho_id'])) {
            $where[] = 'c.despacho_id = :despacho_id';
            $params[':despacho_id'] = (int)$filters['despacho_id'];
        }

        if (!empty($filters['estado'])) {
            $where[] = 'c.estado_archivo = :estado';
            $params[':estado'] = strtoupper(trim((string)$filters['estado']));
        }

        if (!empty($filters['desde'])) {
            $where[] = 'DATE(c.fecha_registro) >= :desde';
            $params[':desde'] = $filters['desde'];
        }

        if (!empty($filters['hasta'])) {
            $where[] = 'DATE(c.fecha_registro) <= :hasta';
            $params[':hasta'] = $filters['hasta'];
        }

        if (!empty($filters['q'])) {
            $where[] = '(c.imputado LIKE :q OR c.agraviado LIKE :q OR c.delito LIKE :q)';
            $params[':q'] = '%' . trim((string)$filters['q']) . '%';
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }
}
