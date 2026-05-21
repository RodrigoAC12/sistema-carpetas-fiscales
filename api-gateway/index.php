<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function gateway_response(bool $success, string $message, mixed $data = null, int $status = 200): void
{
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pathInfo = $_SERVER['PATH_INFO'] ?? '';

if ($pathInfo === '') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $position = strpos($uriPath, $scriptName);
    if ($position !== false) {
        $pathInfo = substr($uriPath, $position + strlen($scriptName));
    }
}

$segments = array_values(array_filter(explode('/', trim($pathInfo, '/'))));

if (!$segments) {
    gateway_response(true, 'API Gateway del Sistema de Carpetas Fiscales', [
        'endpoints' => [
            '/catalogo/fiscalias',
            '/catalogo/despachos',
            '/carpetas',
            '/prestamos',
            '/desarchivamientos',
            '/movimientos',
            '/reportes',
            '/notificaciones',
        ],
    ]);
}

$serviceAliases = [
    'catalogo' => 'catalogo-service',
    'catalogos' => 'catalogo-service',
    'carpeta' => 'carpeta-service',
    'prestamo' => 'prestamo-service',
    'desarchivamiento' => 'desarchivamiento-service',
    'movimiento' => 'movimiento-service',
    'reporte' => 'reporte-service',
    'notificacion' => 'notificacion-service',
];

$resourceMap = [
    'fiscalias' => 'catalogo-service',
    'despachos' => 'catalogo-service',
    'carpetas' => 'carpeta-service',
    'prestamos' => 'prestamo-service',
    'devoluciones' => 'prestamo-service',
    'desarchivamientos' => 'desarchivamiento-service',
    'movimientos' => 'movimiento-service',
    'reportes' => 'reporte-service',
    'notificaciones' => 'notificacion-service',
];

$first = $segments[0];
if (isset($serviceAliases[$first])) {
    $service = $serviceAliases[$first];
    $segments = array_slice($segments, 1);
} elseif (isset($resourceMap[$first])) {
    $service = $resourceMap[$first];
} else {
    gateway_response(false, 'Ruta no encontrada en el API Gateway', null, 404);
}

$routeFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . $service . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'routes.php';

if (!is_file($routeFile)) {
    gateway_response(false, 'No se encontro el archivo de rutas del microservicio', null, 500);
}

$rawBody = file_get_contents('php://input') ?: '';
$input = [];
if ($rawBody !== '') {
    $decoded = json_decode($rawBody, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $input = $decoded;
    }
}
if (!$input && $_POST) {
    $input = $_POST;
}

try {
    $router = require $routeFile;
    if (!is_callable($router)) {
        gateway_response(false, 'El microservicio no devolvio un router valido', null, 500);
    }

    $result = $router($method, $segments, $input, $_GET);
    $status = (int)($result['status'] ?? 200);
    unset($result['status']);

    http_response_code($status);
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    gateway_response(false, $exception->getMessage(), null, 500);
}
