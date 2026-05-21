<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/CatalogoRepository.php';

final class CatalogoService
{
    private CatalogoRepository $repository;

    public function __construct()
    {
        $this->repository = new CatalogoRepository();
    }

    public function listFiscalias(): array
    {
        return $this->repository->fiscalias();
    }

    public function createFiscalia(array $input): array
    {
        $data = $this->normalizeFiscalia($input);

        if ($this->repository->findFiscaliaByCodigo($data['codigo'])) {
            throw new InvalidArgumentException('Ya existe una fiscalia con ese codigo');
        }

        $id = $this->repository->createFiscalia($data);
        return $this->repository->findFiscalia($id) ?? ['id' => $id];
    }

    public function updateFiscalia(int $id, array $input): array
    {
        if (!$this->repository->findFiscalia($id)) {
            throw new InvalidArgumentException('La fiscalia indicada no existe');
        }

        $data = $this->normalizeFiscalia($input);
        if ($this->repository->findFiscaliaByCodigo($data['codigo'], $id)) {
            throw new InvalidArgumentException('Ya existe otra fiscalia con ese codigo');
        }

        $this->repository->updateFiscalia($id, $data);
        return $this->repository->findFiscalia($id) ?? ['id' => $id];
    }

    public function setFiscaliaEstado(int $id, int $estado): array
    {
        if (!$this->repository->findFiscalia($id)) {
            throw new InvalidArgumentException('La fiscalia indicada no existe');
        }

        $this->repository->setFiscaliaEstado($id, $estado === 1 ? 1 : 0);
        return $this->repository->findFiscalia($id) ?? ['id' => $id];
    }

    public function listDespachos(?int $fiscaliaId = null): array
    {
        return $this->repository->despachos($fiscaliaId);
    }

    public function createDespacho(array $input): array
    {
        $data = $this->normalizeDespacho($input);
        $fiscalia = $this->repository->findFiscalia($data['fiscalia_id']);

        if (!$fiscalia || (int)$fiscalia['estado'] !== 1) {
            throw new InvalidArgumentException('La fiscalia indicada no existe o esta inactiva');
        }

        if ($this->repository->findDespachoByCodigo($data['fiscalia_id'], $data['codigo'])) {
            throw new InvalidArgumentException('Ya existe un despacho con ese codigo en la fiscalia seleccionada');
        }

        $id = $this->repository->createDespacho($data);
        return $this->repository->findDespacho($id) ?? ['id' => $id];
    }

    public function updateDespacho(int $id, array $input): array
    {
        if (!$this->repository->findDespacho($id)) {
            throw new InvalidArgumentException('El despacho indicado no existe');
        }

        $data = $this->normalizeDespacho($input);
        $fiscalia = $this->repository->findFiscalia($data['fiscalia_id']);

        if (!$fiscalia || (int)$fiscalia['estado'] !== 1) {
            throw new InvalidArgumentException('La fiscalia indicada no existe o esta inactiva');
        }

        if ($this->repository->findDespachoByCodigo($data['fiscalia_id'], $data['codigo'], $id)) {
            throw new InvalidArgumentException('Ya existe otro despacho con ese codigo en la fiscalia seleccionada');
        }

        $this->repository->updateDespacho($id, $data);
        return $this->repository->findDespacho($id) ?? ['id' => $id];
    }

    public function setDespachoEstado(int $id, int $estado): array
    {
        if (!$this->repository->findDespacho($id)) {
            throw new InvalidArgumentException('El despacho indicado no existe');
        }

        $this->repository->setDespachoEstado($id, $estado === 1 ? 1 : 0);
        return $this->repository->findDespacho($id) ?? ['id' => $id];
    }

    public function validateDespachoFiscalia(int $despachoId, int $fiscaliaId): bool
    {
        return $this->repository->despachoBelongsToFiscalia($despachoId, $fiscaliaId);
    }

    private function normalizeFiscalia(array $input): array
    {
        $codigo = strtoupper(trim((string)($input['codigo'] ?? '')));
        $nombre = trim((string)($input['nombre'] ?? ''));

        if ($codigo === '' || $nombre === '') {
            throw new InvalidArgumentException('El codigo y el nombre de la fiscalia son obligatorios');
        }

        return ['codigo' => $codigo, 'nombre' => $nombre];
    }

    private function normalizeDespacho(array $input): array
    {
        $fiscaliaId = (int)($input['fiscalia_id'] ?? 0);
        $codigo = strtoupper(trim((string)($input['codigo'] ?? '')));
        $nombre = trim((string)($input['nombre'] ?? ''));

        if ($fiscaliaId <= 0 || $codigo === '' || $nombre === '') {
            throw new InvalidArgumentException('Fiscalia, codigo y nombre del despacho son obligatorios');
        }

        return [
            'fiscalia_id' => $fiscaliaId,
            'codigo' => $codigo,
            'nombre' => $nombre,
        ];
    }
}
