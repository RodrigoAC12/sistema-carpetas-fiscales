<?php
declare(strict_types=1);

final class Reporte
{
    public function __construct(
        public string $tipo,
        public array $filtros = [],
        public array $filas = []
    ) {
    }
}
