<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class MovimientoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = MovimientoDatabase::connect();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO movimientos (
                carpeta_id, tipo_movimiento, estado_anterior, estado_nuevo, descripcion, usuario_responsable
             ) VALUES (
                :carpeta_id, :tipo_movimiento, :estado_anterior, :estado_nuevo, :descripcion, :usuario_responsable
             )'
        );
        $stmt->execute([
            ':carpeta_id' => $data['carpeta_id'],
            ':tipo_movimiento' => $data['tipo_movimiento'],
            ':estado_anterior' => $data['estado_anterior'],
            ':estado_nuevo' => $data['estado_nuevo'],
            ':descripcion' => $data['descripcion'],
            ':usuario_responsable' => $data['usuario_responsable'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function byCarpeta(int $carpetaId): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, c.numero_carpeta_fiscal, c.imputado, c.agraviado
             FROM movimientos m
             INNER JOIN carpetas c ON c.id = m.carpeta_id
             WHERE m.carpeta_id = :carpeta_id
             ORDER BY m.fecha_movimiento DESC, m.id DESC'
        );
        $stmt->execute([':carpeta_id' => $carpetaId]);

        return $stmt->fetchAll();
    }

    public function all(array $filters = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['carpeta_id'])) {
            $where[] = 'm.carpeta_id = :carpeta_id';
            $params[':carpeta_id'] = (int)$filters['carpeta_id'];
        }

        if (!empty($filters['numero'])) {
            $where[] = 'c.numero_carpeta_fiscal LIKE :numero';
            $params[':numero'] = '%' . trim((string)$filters['numero']) . '%';
        }

        if (!empty($filters['tipo_movimiento'])) {
            $where[] = 'm.tipo_movimiento = :tipo_movimiento';
            $params[':tipo_movimiento'] = strtoupper(trim((string)$filters['tipo_movimiento']));
        }

        if (!empty($filters['fecha_desde'])) {
            $where[] = 'DATE(m.fecha_movimiento) >= :fecha_desde';
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }

        if (!empty($filters['fecha_hasta'])) {
            $where[] = 'DATE(m.fecha_movimiento) <= :fecha_hasta';
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }

        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare(
            "SELECT m.*, c.numero_carpeta_fiscal, c.imputado, c.agraviado
             FROM movimientos m
             INNER JOIN carpetas c ON c.id = m.carpeta_id
             {$sqlWhere}
             ORDER BY m.fecha_movimiento DESC, m.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function carpetaExists(int $carpetaId): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM carpetas WHERE id = :id');
        $stmt->execute([':id' => $carpetaId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM movimientos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
