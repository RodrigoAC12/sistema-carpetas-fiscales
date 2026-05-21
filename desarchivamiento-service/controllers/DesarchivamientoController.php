<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/DesarchivamientoService.php';

final class DesarchivamientoController
{
    private DesarchivamientoService $service;

    public function __construct()
    {
        $this->service = new DesarchivamientoService();
    }

    public function list(array $query): array
    {
        return $this->ok('Desarchivamientos obtenidos correctamente', $this->service->list($query));
    }

    public function create(array $input): array
    {
        return $this->ok('Desarchivamiento registrado correctamente', $this->service->create($input), 201);
    }

    public function byCarpeta(int $carpetaId): array
    {
        return $this->ok('Desarchivamientos de carpeta obtenidos correctamente', $this->service->byCarpeta($carpetaId));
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
