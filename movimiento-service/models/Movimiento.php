<?php
declare(strict_types=1);

final class Movimiento
{
    public function __construct(
        public ?int $id,
        public int $carpetaId,
        public string $tipoMovimiento,
        public ?string $estadoAnterior,
        public string $estadoNuevo,
        public string $descripcion,
        public string $usuarioResponsable
    ) {
    }
}
