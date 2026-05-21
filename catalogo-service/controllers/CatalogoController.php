<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/CatalogoService.php';

final class CatalogoController
{
    private CatalogoService $service;

    public function __construct()
    {
        $this->service = new CatalogoService();
    }

    public function listFiscalias(): array
    {
        return $this->ok('Fiscalias obtenidas correctamente', $this->service->listFiscalias());
    }

    public function createFiscalia(array $input): array
    {
        return $this->ok('Fiscalia registrada correctamente', $this->service->createFiscalia($input), 201);
    }

    public function updateFiscalia(int $id, array $input): array
    {
        return $this->ok('Fiscalia actualizada correctamente', $this->service->updateFiscalia($id, $input));
    }

    public function setFiscaliaEstado(int $id, array $input): array
    {
        $estado = (int)($input['estado'] ?? 0);
        return $this->ok('Estado de fiscalia actualizado correctamente', $this->service->setFiscaliaEstado($id, $estado));
    }

    public function listDespachos(?int $fiscaliaId = null): array
    {
        return $this->ok('Despachos obtenidos correctamente', $this->service->listDespachos($fiscaliaId));
    }

    public function createDespacho(array $input): array
    {
        return $this->ok('Despacho registrado correctamente', $this->service->createDespacho($input), 201);
    }

    public function updateDespacho(int $id, array $input): array
    {
        return $this->ok('Despacho actualizado correctamente', $this->service->updateDespacho($id, $input));
    }

    public function setDespachoEstado(int $id, array $input): array
    {
        $estado = (int)($input['estado'] ?? 0);
        return $this->ok('Estado de despacho actualizado correctamente', $this->service->setDespachoEstado($id, $estado));
    }

    public function validateDespachoFiscalia(int $despachoId, int $fiscaliaId): array
    {
        return $this->ok('Validacion realizada correctamente', [
            'valido' => $this->service->validateDespachoFiscalia($despachoId, $fiscaliaId),
        ]);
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
