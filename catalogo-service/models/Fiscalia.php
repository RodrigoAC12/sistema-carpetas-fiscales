<?php
declare(strict_types=1);

final class Fiscalia
{
    public function __construct(
        public ?int $id,
        public string $codigo,
        public string $nombre,
        public int $estado = 1,
        public ?string $fechaRegistro = null
    ) {
    }
}
