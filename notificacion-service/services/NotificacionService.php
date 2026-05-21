<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/NotificacionRepository.php';

final class NotificacionService
{
    private NotificacionRepository $repository;

    public function __construct()
    {
        $this->repository = new NotificacionRepository();
    }

    public function list(): array
    {
        return $this->repository->all();
    }

    public function enviarRecordatorios(): array
    {
        $prestamos = $this->repository->activePrestamos();
        $enviadas = [];
        $omitidas = [];

        foreach ($prestamos as $prestamo) {
            $dias = max(0, (int)$prestamo['dias_transcurridos']);
            $tipos = [];

            if ($dias >= 5) {
                $tipos[] = 'RECORDATORIO_DIA_5';
            }

            if ($dias >= 10) {
                $tipos[] = 'RECORDATORIO_DIA_10';
            }

            foreach ($tipos as $tipo) {
                if ($this->repository->exists((int)$prestamo['id'], $tipo)) {
                    $omitidas[] = [
                        'prestamo_id' => (int)$prestamo['id'],
                        'tipo_alerta' => $tipo,
                        'motivo' => 'Ya existia una notificacion registrada',
                    ];
                    continue;
                }

                $data = [
                    'prestamo_id' => (int)$prestamo['id'],
                    'carpeta_id' => (int)$prestamo['carpeta_id'],
                    'correo_destino' => $prestamo['correo_electronico'],
                    'tipo_alerta' => $tipo,
                    'dias_transcurridos' => $dias,
                    'estado_envio' => 'SIMULADO',
                ];

                $data['id'] = $this->repository->create($data);
                $data['alerta_color'] = $this->alertColor($dias);
                $data['mensaje_simulado'] = sprintf(
                    'Recordatorio simulado para %s: la carpeta %s lleva %d dias prestada.',
                    $prestamo['correo_electronico'],
                    $prestamo['numero_carpeta_fiscal'],
                    $dias
                );
                $enviadas[] = $data;
            }
        }

        return [
            'enviadas' => $enviadas,
            'omitidas' => $omitidas,
            'total_enviadas' => count($enviadas),
            'total_omitidas' => count($omitidas),
        ];
    }

    public function alertColor(int $dias): string
    {
        if ($dias <= 3) {
            return 'VERDE';
        }

        if ($dias <= 5) {
            return 'AMARILLO';
        }

        if ($dias <= 9) {
            return 'NARANJA';
        }

        return 'ROJO';
    }
}
