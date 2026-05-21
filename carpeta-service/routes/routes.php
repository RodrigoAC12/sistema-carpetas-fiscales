<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/CarpetaController.php';

return function (string $method, array $segments, array $input, array $query): array {
    $controller = new CarpetaController();

    try {
        if (($segments[0] ?? '') !== 'carpetas') {
            return [
                'success' => false,
                'message' => 'Ruta de carpetas no encontrada',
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

        if ($method === 'GET' && ($segments[1] ?? '') === 'numero' && isset($segments[2])) {
            return $controller->findByNumero($segments[2]);
        }

        $id = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;
        if ($id !== null && $method === 'GET' && count($segments) === 2) {
            return $controller->find($id);
        }

        if ($id !== null && $method === 'PUT' && count($segments) === 2) {
            return $controller->update($id, $input);
        }

        if ($id !== null && $method === 'PATCH' && ($segments[2] ?? '') === 'estado') {
            return $controller->changeEstado($id, $input);
        }

        if ($id !== null && $method === 'GET' && ($segments[2] ?? '') === 'disponibilidad-prestamo') {
            return $controller->disponibilidadPrestamo($id);
        }

        if ($id !== null && $method === 'GET' && ($segments[2] ?? '') === 'disponibilidad-desarchivamiento') {
            return $controller->disponibilidadDesarchivamiento($id);
        }

        return [
            'success' => false,
            'message' => 'Ruta de carpetas no encontrada',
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
