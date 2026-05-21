<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/CarpetaService.php';

final class CarpetaController
{
    private CarpetaService $service;

    public function __construct()
    {
        $this->service = new CarpetaService();
    }

    public function list(array $query): array
    {
        return $this->ok('Carpetas obtenidas correctamente', $this->service->list($query));
    }

    public function find(int $id): array
    {
        return $this->ok('Carpeta obtenida correctamente', $this->service->find($id));
    }

    public function findByNumero(string $numero): array
    {
        return $this->ok('Carpeta obtenida correctamente', $this->service->findByNumero(urldecode($numero)));
    }

    public function create(array $input): array
    {
        return $this->ok('Carpeta registrada correctamente', $this->service->create($input), 201);
    }

    public function update(int $id, array $input): array
    {
        return $this->ok('Carpeta actualizada correctamente', $this->service->update($id, $input));
    }

    public function changeEstado(int $id, array $input): array
    {
        return $this->ok('Estado de carpeta actualizado correctamente', $this->service->changeEstado($id, $input));
    }

    public function disponibilidadPrestamo(int $id): array
    {
        return $this->ok('Disponibilidad de prestamo validada correctamente', $this->service->disponibilidadPrestamo($id));
    }

    public function disponibilidadDesarchivamiento(int $id): array
    {
        return $this->ok('Disponibilidad de desarchivamiento validada correctamente', $this->service->disponibilidadDesarchivamiento($id));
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
