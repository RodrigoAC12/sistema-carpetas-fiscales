<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/MovimientoRepository.php';

final class MovimientoService
{
    private const TIPOS = ['REGISTRO', 'PRESTAMO', 'DEVOLUCION', 'DESARCHIVAMIENTO', 'ACTUALIZACION'];

    private MovimientoRepository $repository;

    public function __construct()
    {
        $this->repository = new MovimientoRepository();
    }

    public function create(array $input): array
    {
        $data = $this->normalize($input);

        if (!$this->repository->carpetaExists($data['carpeta_id'])) {
            throw new InvalidArgumentException('La carpeta indicada no existe');
        }

        $id = $this->repository->create($data);
        return $this->repository->find($id) ?? ['id' => $id];
    }

    public function byCarpeta(int $carpetaId): array
    {
        if (!$this->repository->carpetaExists($carpetaId)) {
            throw new InvalidArgumentException('La carpeta indicada no existe');
        }

        return $this->repository->byCarpeta($carpetaId);
    }

    public function all(array $filters): array
    {
        return $this->repository->all($filters);
    }

    private function normalize(array $input): array
    {
        $tipo = strtoupper(trim((string)($input['tipo_movimiento'] ?? '')));
        $data = [
            'carpeta_id' => (int)($input['carpeta_id'] ?? 0),
            'tipo_movimiento' => $tipo,
            'estado_anterior' => isset($input['estado_anterior']) ? trim((string)$input['estado_anterior']) : null,
            'estado_nuevo' => trim((string)($input['estado_nuevo'] ?? '')),
            'descripcion' => trim((string)($input['descripcion'] ?? '')),
            'usuario_responsable' => trim((string)($input['usuario_responsable'] ?? 'Archivo Central')),
        ];

        if ($data['carpeta_id'] <= 0 || !in_array($tipo, self::TIPOS, true) || $data['estado_nuevo'] === '' || $data['descripcion'] === '') {
            throw new InvalidArgumentException('Datos de movimiento incompletos o invalidos');
        }

        return $data;
    }
}
