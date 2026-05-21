<?php
declare(strict_types=1);

require_once __DIR__ . '/../services/ReporteService.php';

final class ReporteController
{
    private ReporteService $service;

    public function __construct()
    {
        $this->service = new ReporteService();
    }

    public function dashboard(): array
    {
        return $this->ok('Dashboard obtenido correctamente', $this->service->dashboard());
    }

    public function generate(string $type, array $query): array
    {
        return $this->ok('Reporte generado correctamente', $this->service->generate($type, $query));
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
