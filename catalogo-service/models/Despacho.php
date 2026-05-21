<?php
declare(strict_types=1);

final class Despacho
{
    public function __construct(
        public ?int $id,
        public int $fiscaliaId,
        public string $codigo,
        public string $nombre,
        public int $estado = 1,
        public ?string $fechaRegistro = null
    ) {
    }
}
