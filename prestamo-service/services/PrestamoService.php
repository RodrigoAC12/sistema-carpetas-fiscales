<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/PrestamoRepository.php';

final class PrestamoService
{
    private PrestamoRepository $repository;

    public function __construct()
    {
        $this->repository = new PrestamoRepository();
    }

    public function list(array $filters): array
    {
        return $this->repository->all($filters);
    }

    public function active(): array
    {
        return $this->repository->active();
    }

    public function byCarpeta(int $carpetaId): array
    {
        $prestamo = $this->repository->activeByCarpeta($carpetaId);
        if (!$prestamo) {
            throw new InvalidArgumentException('No existe un prestamo activo para la carpeta indicada');
        }

        return $prestamo;
    }

    public function create(array $input): array
    {
        $data = $this->normalizePrestamo($input);
        $carpeta = $this->resolveCarpeta($data);

        if ($carpeta['estado_archivo'] !== 'ARCHIVO_CENTRAL') {
            throw new InvalidArgumentException('Solo se puede prestar una carpeta en ARCHIVO_CENTRAL');
        }

        if (!$this->repository->fiscaliaActiva($data['fiscalia_solicitante_id'])) {
            throw new InvalidArgumentException('La fiscalia solicitante no existe o esta inactiva');
        }

        if ($this->repository->activeByCarpeta((int)$carpeta['id'])) {
            throw new InvalidArgumentException('La carpeta ya tiene un prestamo activo');
        }

        return $this->repository->transaction(function () use ($data, $carpeta) {
            $data['carpeta_id'] = (int)$carpeta['id'];
            $id = $this->repository->create($data);
            $this->repository->updateCarpetaEstado((int)$carpeta['id'], 'PRESTADA');
            $this->repository->registerMovimiento(
                (int)$carpeta['id'],
                'PRESTAMO',
                $carpeta['estado_archivo'],
                'PRESTADA',
                'Prestamo registrado: ' . $data['motivo_prestamo'],
                $data['solicitante']
            );

            return $this->repository->find($id);
        });
    }

    public function devolver(int $prestamoId, array $input): array
    {
        $prestamo = $this->repository->find($prestamoId);
        if (!$prestamo || $prestamo['estado_prestamo'] !== 'ACTIVO') {
            throw new InvalidArgumentException('Debe existir un prestamo ACTIVO para registrar la devolucion');
        }

        $carpeta = $this->repository->findCarpetaById((int)$prestamo['carpeta_id']);
        if (!$carpeta || $carpeta['estado_archivo'] !== 'PRESTADA') {
            throw new InvalidArgumentException('Solo se puede devolver una carpeta que esta PRESTADA');
        }

        $observacion = trim((string)($input['observacion_devolucion'] ?? $input['observacion'] ?? 'Devuelto sin observaciones'));
        $fechaDevolucion = trim((string)($input['fecha_devolucion'] ?? date('Y-m-d')));
        $usuario = trim((string)($input['usuario_responsable'] ?? 'Archivo Central'));

        return $this->repository->transaction(function () use ($prestamoId, $prestamo, $observacion, $fechaDevolucion, $usuario) {
            $this->repository->markReturned($prestamoId, $fechaDevolucion, $observacion);
            $this->repository->updateCarpetaEstado((int)$prestamo['carpeta_id'], 'ARCHIVO_CENTRAL');
            $this->repository->registerMovimiento(
                (int)$prestamo['carpeta_id'],
                'DEVOLUCION',
                'PRESTADA',
                'ARCHIVO_CENTRAL',
                'Devolucion registrada: ' . $observacion,
                $usuario
            );

            return $this->repository->find($prestamoId);
        });
    }

    private function normalizePrestamo(array $input): array
    {
        $fechaPrestamo = trim((string)($input['fecha_prestamo'] ?? date('Y-m-d')));
        $data = [
            'carpeta_id' => (int)($input['carpeta_id'] ?? 0),
            'numero_carpeta_fiscal' => trim((string)($input['numero_carpeta_fiscal'] ?? '')),
            'fiscalia_solicitante_id' => (int)($input['fiscalia_solicitante_id'] ?? 0),
            'solicitante' => trim((string)($input['solicitante'] ?? '')),
            'fecha_prestamo' => $fechaPrestamo,
            'motivo_prestamo' => trim((string)($input['motivo_prestamo'] ?? '')),
        ];

        if ($data['carpeta_id'] <= 0 && $data['numero_carpeta_fiscal'] === '') {
            throw new InvalidArgumentException('Debe indicar la carpeta fiscal a prestar');
        }

        if ($data['fiscalia_solicitante_id'] <= 0 || $data['solicitante'] === '' || $data['motivo_prestamo'] === '') {
            throw new InvalidArgumentException('Fiscalia solicitante, solicitante y motivo son obligatorios');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaPrestamo)) {
            throw new InvalidArgumentException('La fecha de prestamo debe tener formato YYYY-MM-DD');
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
