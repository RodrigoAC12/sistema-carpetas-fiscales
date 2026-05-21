<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/DesarchivamientoRepository.php';

final class DesarchivamientoService
{
    private DesarchivamientoRepository $repository;

    public function __construct()
    {
        $this->repository = new DesarchivamientoRepository();
    }

    public function list(array $filters): array
    {
        return $this->repository->all($filters);
    }

    public function byCarpeta(int $carpetaId): array
    {
        return $this->repository->byCarpeta($carpetaId);
    }

    public function create(array $input): array
    {
        $data = $this->normalize($input);
        $carpeta = $this->resolveCarpeta($data);

        if ($carpeta['estado_archivo'] !== 'ARCHIVO_CENTRAL') {
            throw new InvalidArgumentException('Solo se puede desarchivar una carpeta en ARCHIVO_CENTRAL');
        }

        return $this->repository->transaction(function () use ($data, $carpeta) {
            $data['carpeta_id'] = (int)$carpeta['id'];
            $id = $this->repository->create($data);
            $this->repository->updateCarpetaEstado((int)$carpeta['id'], 'DESARCHIVADA');
            $this->repository->registerMovimiento(
                (int)$carpeta['id'],
                'DESARCHIVAMIENTO',
                $carpeta['estado_archivo'],
                'DESARCHIVADA',
                'Desarchivamiento registrado: ' . $data['motivo'],
                $data['solicitante']
            );

            $rows = $this->repository->all(['numero' => $carpeta['numero_carpeta_fiscal']]);
            return $rows[0] ?? ['id' => $id];
        });
    }

    private function normalize(array $input): array
    {
        $fecha = trim((string)($input['fecha_desarchivamiento'] ?? date('Y-m-d')));
        $data = [
            'carpeta_id' => (int)($input['carpeta_id'] ?? 0),
            'numero_carpeta_fiscal' => trim((string)($input['numero_carpeta_fiscal'] ?? '')),
            'fecha_desarchivamiento' => $fecha,
            'motivo' => trim((string)($input['motivo'] ?? '')),
            'solicitante' => trim((string)($input['solicitante'] ?? '')),
            'observacion' => trim((string)($input['observacion'] ?? '')),
        ];

        if ($data['carpeta_id'] <= 0 && $data['numero_carpeta_fiscal'] === '') {
            throw new InvalidArgumentException('Debe indicar la carpeta a desarchivar');
        }

        if ($data['motivo'] === '' || $data['solicitante'] === '') {
            throw new InvalidArgumentException('Motivo y solicitante son obligatorios');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            throw new InvalidArgumentException('La fecha de desarchivamiento debe tener formato YYYY-MM-DD');
        }

        return $data;
    }

    private function resolveCarpeta(array $data): array
    {
        $carpeta = $data['carpeta_id'] > 0
            ? $this->repository->findCarpetaById($data['carpeta_id'])
            : $this->repository->findCarpetaByNumero($data['numero_carpeta_fiscal']);

        if (!$carpeta) {
            throw new InvalidArgumentException('La carpeta fiscal indicada no existe');
        }

        return $carpeta;
    }
}
