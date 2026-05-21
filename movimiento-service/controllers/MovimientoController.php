<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/MovimientoService.php';

final class MovimientoController
{
    private MovimientoService $service;

    public function __construct()
    {
        $this->service = new MovimientoService();
    }

    public function create(array $input): array
    {
        return $this->ok('Movimiento registrado correctamente', $this->service->create($input), 201);
    }

    public function byCarpeta(int $carpetaId): array
    {
        return $this->ok('Historial obtenido correctamente', $this->service->byCarpeta($carpetaId));
    }

    public function all(array $query): array
    {
        return $this->ok('Movimientos obtenidos correctamente', $this->service->all($query));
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
