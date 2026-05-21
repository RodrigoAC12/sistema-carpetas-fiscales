<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/PrestamoController.php';

return function (string $method, array $segments, array $input, array $query): array {
    $controller = new PrestamoController();
    $resource = $segments[0] ?? '';

    try {
        if ($resource === 'devoluciones' && $method === 'POST') {
            return $controller->devolverDesdePayload($input);
        }

        if ($resource !== 'prestamos') {
            return [
                'success' => false,
                'message' => 'Ruta de prestamos no encontrada',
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

        if ($method === 'GET' && ($segments[1] ?? '') === 'activos') {
            return $controller->active();
        }

        if ($method === 'GET' && ($segments[1] ?? '') === 'carpeta' && isset($segments[2]) && is_numeric($segments[2])) {
            return $controller->byCarpeta((int)$segments[2]);
        }

        $id = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;
        if ($id !== null && $method === 'POST' && ($segments[2] ?? '') === 'devolver') {
            return $controller->devolver($id, $input);
        }

        return [
            'success' => false,
            'message' => 'Ruta de prestamos no encontrada',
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
