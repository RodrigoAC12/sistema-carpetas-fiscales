<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class NotificacionRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = NotificacionDatabase::connect();
    }

    public function activePrestamos(): array
    {
        $stmt = $this->db->query(
            'SELECT p.*,
                    DATEDIFF(CURDATE(), p.fecha_prestamo) AS dias_transcurridos,
                    c.numero_carpeta_fiscal, c.correo_electronico, c.imputado, c.agraviado
             FROM prestamos p
             INNER JOIN carpetas c ON c.id = p.carpeta_id
             WHERE p.estado_prestamo = "ACTIVO"
             ORDER BY p.fecha_prestamo ASC'
        );

        return $stmt->fetchAll();
    }

    public function exists(int $prestamoId, string $tipoAlerta): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM notificaciones
             WHERE prestamo_id = :prestamo_id AND tipo_alerta = :tipo_alerta'
        );
        $stmt->execute([':prestamo_id' => $prestamoId, ':tipo_alerta' => $tipoAlerta]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO notificaciones (
                prestamo_id, carpeta_id, correo_destino, tipo_alerta,
                dias_transcurridos, estado_envio
             ) VALUES (
                :prestamo_id, :carpeta_id, :correo_destino, :tipo_alerta,
                :dias_transcurridos, :estado_envio
             )'
        );
        $stmt->execute([
            ':prestamo_id' => $data['prestamo_id'],
            ':carpeta_id' => $data['carpeta_id'],
            ':correo_destino' => $data['correo_destino'],
            ':tipo_alerta' => $data['tipo_alerta'],
            ':dias_transcurridos' => $data['dias_transcurridos'],
            ':estado_envio' => $data['estado_envio'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT n.*, c.numero_carpeta_fiscal, p.solicitante
             FROM notificaciones n
             INNER JOIN carpetas c ON c.id = n.carpeta_id
             INNER JOIN prestamos p ON p.id = n.prestamo_id
             ORDER BY n.fecha_envio DESC, n.id DESC'
        );

        return $stmt->fetchAll();
    }
}
