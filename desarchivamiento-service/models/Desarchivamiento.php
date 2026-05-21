<?php
declare(strict_types=1);

final class Desarchivamiento
{
    public function __construct(
        public ?int $id,
        public int $carpetaId,
        public string $fechaDesarchivamiento,
        public string $motivo,
        public string $solicitante,
        public ?string $observacion = null
    ) {
    }
}
