<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/DesarchivamientoController.php';

return function (string $method, array $segments, array $input, array $query): array {
    $controller = new DesarchivamientoController();

    try {
        if (($segments[0] ?? '') !== 'desarchivamientos') {
            return [
                'success' => false,
                'message' => 'Ruta de desarchivamientos no encontrada',
                'data' => null,
                'status' => 404,
            ];
        }

        if ($method === 'GET' && count($segments) === 1) {
            return $controller->list($query);
        }

        if ($method === 'POST' && count($segments) === 1) {
            return $controller->create($input);
        }

        if ($method === 'GET' && ($segments[1] ?? '') === 'carpeta' && isset($segments[2]) && is_numeric($segments[2])) {
            return $controller->byCarpeta((int)$segments[2]);
        }

        return [
            'success' => false,
            'message' => 'Ruta de desarchivamientos no encontrada',
            'data' => null,
            'status' => 404,
        ];
    } catch (InvalidArgumentException $exception) {
        return [
            'success' => false,
            'message' => $exception->getMessage(),
            'data' => null,
            'status' => 422,
        ];
    }
};
