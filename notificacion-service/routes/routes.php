<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/NotificacionController.php';

return function (string $method, array $segments, array $input, array $query): array {
    $controller = new NotificacionController();

    if (($segments[0] ?? '') !== 'notificaciones') {
        return [
            'success' => false,
            'message' => 'Ruta de notificaciones no encontrada',
            'data' => null,
            'status' => 404,
        ];
    }

    if ($method === 'GET' && count($segments) === 1) {
        return $controller->list();
    }

    if ($method === 'POST' && ($segments[1] ?? '') === 'enviar-recordatorios') {
        return $controller->enviarRecordatorios();
    }

    return [
        'success' => false,
        'message' => 'Ruta de notificaciones no encontrada',
        'data' => null,
        'status' => 404,
    ];
};
