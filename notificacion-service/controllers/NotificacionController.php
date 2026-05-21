<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/NotificacionService.php';

final class NotificacionController
{
    private NotificacionService $service;

    public function __construct()
    {
        $this->service = new NotificacionService();
    }

    public function list(): array
    {
        return $this->ok('Notificaciones obtenidas correctamente', $this->service->list());
    }

    public function enviarRecordatorios(): array
    {
        return $this->ok('Proceso de recordatorios ejecutado correctamente', $this->service->enviarRecordatorios());
    }

    private function ok(string $message, mixed $data = null, int $status = 200): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'status' => $status,
        ];
    }
}
