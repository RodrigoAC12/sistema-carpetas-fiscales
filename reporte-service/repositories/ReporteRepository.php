<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class ReporteRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = ReporteDatabase::connect();
    }

    public function carpetas(array $filters = []): array
    {
        [$where, $params] = $this->carpetaFilters($filters, 'c');
        $stmt = $this->db->prepare(
            "SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre,
                    d.codigo AS despacho_codigo, d.nombre AS despacho_nombre
             FROM carpetas c
             INNER JOIN fiscalias f ON f.id = c.fiscalia_id
             INNER JOIN despachos d ON d.id = c.despacho_id
             {$where}
             ORDER BY c.fecha_registro DESC, c.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function prestadas(array $filters = []): array
    {
        $filters['estado_prestamo'] = 'ACTIVO';
        return $this->prestamos($filters);
    }

    public function devueltas(array $filters = []): array
    {
        $filters['estado_prestamo'] = 'DEVUELTO';
        return $this->prestamos($filters);
    }

    public function desarchivadas(array $filters = []): array
    {
        $where = [];
        $params = [];
        $this->appendCommonFilters($where, $params, $filters, 'c', 'da.fecha_desarchivamiento');

        if (!empty($filters['solicitante'])) {
            $where[] = 'da.solicitante LIKE :solicitante';
            $params[':solicitante'] = '%' . trim((string)$filters['solicitante']) . '%';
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

    public function movimientos(array $filters = []): array
    {
        $where = [];
        $params = [];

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

    public function dashboard(): array
    {
        $counts = [
            'total_carpetas' => (int)$this->db->query('SELECT COUNT(*) FROM carpetas')->fetchColumn(),
            'archivo_central' => (int)$this->db->query('SELECT COUNT(*) FROM carpetas WHERE estado_archivo = "ARCHIVO_CENTRAL"')->fetchColumn(),
            'prestadas' => (int)$this->db->query('SELECT COUNT(*) FROM carpetas WHERE estado_archivo = "PRESTADA"')->fetchColumn(),
            'desarchivadas' => (int)$this->db->query('SELECT COUNT(*) FROM carpetas WHERE estado_archivo = "DESARCHIVADA"')->fetchColumn(),
        ];

        $alertStmt = $this->db->query(
            'SELECT
                SUM(CASE WHEN DATEDIFF(CURDATE(), fecha_prestamo) <= 3 THEN 1 ELSE 0 END) AS verde,
                SUM(CASE WHEN DATEDIFF(CURDATE(), fecha_prestamo) BETWEEN 4 AND 5 THEN 1 ELSE 0 END) AS amarillo,
                SUM(CASE WHEN DATEDIFF(CURDATE(), fecha_prestamo) BETWEEN 6 AND 9 THEN 1 ELSE 0 END) AS naranja,
                SUM(CASE WHEN DATEDIFF(CURDATE(), fecha_prestamo) >= 10 THEN 1 ELSE 0 END) AS rojo
             FROM prestamos
             WHERE estado_prestamo = "ACTIVO"'
        );
        $alerts = $alertStmt->fetch() ?: ['verde' => 0, 'amarillo' => 0, 'naranja' => 0, 'rojo' => 0];

        $movements = $this->db->query(
            'SELECT m.*, c.numero_carpeta_fiscal
             FROM movimientos m
             INNER JOIN carpetas c ON c.id = m.carpeta_id
             ORDER BY m.fecha_movimiento DESC, m.id DESC
             LIMIT 8'
        )->fetchAll();

        return [
            'resumen' => $counts,
            'alertas' => [
                'verde' => (int)($alerts['verde'] ?? 0),
                'amarillo' => (int)($alerts['amarillo'] ?? 0),
                'naranja' => (int)($alerts['naranja'] ?? 0),
                'rojo' => (int)($alerts['rojo'] ?? 0),
            ],
            'ultimos_movimientos' => $movements,
        ];
    }

    private function prestamos(array $filters): array
    {
        $where = [];
        $params = [];
        $this->appendCommonFilters($where, $params, $filters, 'c', 'p.fecha_prestamo');

        if (!empty($filters['estado_prestamo'])) {
            $where[] = 'p.estado_prestamo = :estado_prestamo';
            $params[':estado_prestamo'] = strtoupper(trim((string)$filters['estado_prestamo']));
        }

        if (!empty($filters['solicitante'])) {
            $where[] = 'p.solicitante LIKE :solicitante';
            $params[':solicitante'] = '%' . trim((string)$filters['solicitante']) . '%';
        }

        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare(
            "SELECT p.*,
                    DATEDIFF(CURDATE(), p.fecha_prestamo) AS dias_transcurridos,
                    CASE
                      WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) <= 3 THEN 'VERDE'
                      WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) BETWEEN 4 AND 5 THEN 'AMARILLO'
                      WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) BETWEEN 6 AND 9 THEN 'NARANJA'
                      ELSE 'ROJO'
                    END AS alerta_color,
                    c.numero_carpeta_fiscal, c.imputado, c.agraviado, c.delito,
                    c.estado_archivo, fs.codigo AS fiscalia_solicitante_codigo,
                    fs.nombre AS fiscalia_solicitante_nombre
             FROM prestamos p
             INNER JOIN carpetas c ON c.id = p.carpeta_id
             INNER JOIN fiscalias fs ON fs.id = p.fiscalia_solicitante_id
             {$sqlWhere}
             ORDER BY p.fecha_prestamo DESC, p.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    private function carpetaFilters(array $filters, string $alias): array
    {
        $where = [];
        $params = [];
        $this->appendCommonFilters($where, $params, $filters, $alias, "{$alias}.fecha_registro");

        if (!empty($filters['estado'])) {
            $where[] = "{$alias}.estado_archivo = :estado";
            $params[':estado'] = strtoupper(trim((string)$filters['estado']));
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    private function appendCommonFilters(array &$where, array &$params, array $filters, string $carpetaAlias, string $dateColumn): void
    {
        if (!empty($filters['numero'])) {
            $where[] = "{$carpetaAlias}.numero_carpeta_fiscal LIKE :numero";
            $params[':numero'] = '%' . trim((string)$filters['numero']) . '%';
        }

        if (!empty($filters['fiscalia_id'])) {
            $where[] = "{$carpetaAlias}.fiscalia_id = :fiscalia_id";
            $params[':fiscalia_id'] = (int)$filters['fiscalia_id'];
        }

        if (!empty($filters['despacho_id'])) {
            $where[] = "{$carpetaAlias}.despacho_id = :despacho_id";
            $params[':despacho_id'] = (int)$filters['despacho_id'];
        }

        if (!empty($filters['fecha_desde'])) {
            $where[] = "DATE({$dateColumn}) >= :fecha_desde";
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }

        if (!empty($filters['fecha_hasta'])) {
            $where[] = "DATE({$dateColumn}) <= :fecha_hasta";
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }
    }
}
