<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/ReporteRepository.php';

final class ReporteService
{
    private ReporteRepository $repository;

    public function __construct()
    {
        $this->repository = new ReporteRepository();
    }

    public function dashboard(): array
    {
        return $this->repository->dashboard();
    }

    public function generate(string $type, array $filters): array
    {
        return match ($type) {
            'carpetas' => $this->repository->carpetas($filters),
            'prestadas' => $this->repository->prestadas($filters),
            'devueltas' => $this->repository->devueltas($filters),
            'desarchivadas' => $this->repository->desarchivadas($filters),
            'movimientos' => $this->repository->movimientos($filters),
            default => throw new InvalidArgumentException('Tipo de reporte no soportado'),
        };
    }
}
