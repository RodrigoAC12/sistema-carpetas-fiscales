<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/PrestamoService.php';

final class PrestamoController
{
    private PrestamoService $service;

    public function __construct()
    {
        $this->service = new PrestamoService();
    }

    public function list(array $query): array
    {
        return $this->ok('Prestamos obtenidos correctamente', $this->service->list($query));
    }

    public function active(): array
    {
        return $this->ok('Prestamos activos obtenidos correctamente', $this->service->active());
    }

    public function byCarpeta(int $carpetaId): array
    {
        return $this->ok('Prestamo activo obtenido correctamente', $this->service->byCarpeta($carpetaId));
    }

    public function create(array $input): array
    {
        return $this->ok('Prestamo registrado correctamente', $this->service->create($input), 201);
    }

    public function devolver(int $id, array $input): array
    {
        return $this->ok('Devolucion registrada correctamente', $this->service->devolver($id, $input));
    }

    public function devolverDesdePayload(array $input): array
    {
        $id = (int)($input['prestamo_id'] ?? 0);
        if ($id <= 0) {
            throw new InvalidArgumentException('Debe seleccionar un prestamo activo');
        }

        return $this->devolver($id, $input);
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
