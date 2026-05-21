<?php
declare(strict_types=1);

final class Carpeta
{
    public function __construct(
        public ?int $id,
        public string $numeroCarpetaFiscal,
        public string $imputado,
        public string $agraviado,
        public string $delito,
        public int $fiscaliaId,
        public int $despachoId,
        public string $fiscalResponsable,
        public int $folios,
        public string $estadoDocumental,
        public string $correoElectronico,
        public string $estadoArchivo = 'ARCHIVO_CENTRAL'
    ) {
    }
}
