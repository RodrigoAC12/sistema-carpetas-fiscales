<?php
declare(strict_types=1);

final class Notificacion
{
    public function __construct(
        public ?int $id,
        public int $prestamoId,
        public int $carpetaId,
        public string $correoDestino,
        public string $tipoAlerta,
        public int $diasTranscurridos,
        public string $estadoEnvio = 'SIMULADO'
    ) {
    }
}
