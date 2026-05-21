<?php
declare(strict_types=1);

final class Prestamo
{
    public function __construct(
        public ?int $id,
        public int $carpetaId,
        public int $fiscaliaSolicitanteId,
        public string $solicitante,
        public string $fechaPrestamo,
        public string $motivoPrestamo,
        public string $estadoPrestamo = 'ACTIVO',
        public ?string $fechaDevolucion = null,
        public ?string $observacionDevolucion = null
    ) {
    }
}
