<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/CatalogoController.php';

return function (string $method, array $segments, array $input, array $query): array {
    $controller = new CatalogoController();
    $resource = $segments[0] ?? '';

    try {
        if ($resource === 'fiscalias') {
            $id = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;

            if ($method === 'GET' && $id !== null && ($segments[2] ?? '') === 'despachos') {
                return $controller->listDespachos($id);
            }

            if ($method === 'GET' && $id === null) {
                return $controller->listFiscalias();
            }

            if ($method === 'POST' && $id === null) {
                return $controller->createFiscalia($input);
            }

            if ($method === 'PUT' && $id !== null) {
                return $controller->updateFiscalia($id, $input);
            }

            if ($method === 'PATCH' && $id !== null) {
                return $controller->setFiscaliaEstado($id, $input);
            }
        }

        if ($resource === 'despachos') {
            $id = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;

            if ($method === 'GET' && ($segments[1] ?? '') === 'validar') {
                return $controller->validateDespachoFiscalia((int)($query['despacho_id'] ?? 0), (int)($query['fiscalia_id'] ?? 0));
            }

            if ($method === 'GET') {
                $fiscaliaId = isset($query['fiscalia_id']) && $query['fiscalia_id'] !== '' ? (int)$query['fiscalia_id'] : null;
                return $controller->listDespachos($fiscaliaId);
            }

            if ($method === 'POST' && $id === null) {
                return $controller->createDespacho($input);
            }

            if ($method === 'PUT' && $id !== null) {
                return $controller->updateDespacho($id, $input);
            }

            if ($method === 'PATCH' && $id !== null) {
                return $controller->setDespachoEstado($id, $input);
            }
        }

        return [
            'success' => false,
            'message' => 'Ruta de catalogo no encontrada',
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
