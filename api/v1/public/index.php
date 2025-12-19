<?php

declare(strict_types=1);

require_once __DIR__ . "/../vendor/autoload.php";

use Core\Router;
use App\Utils\CsvDataHandler;
use App\Controllers\UsuarioController;
use App\Controllers\VideojuegoController;

$router = new Router();

$router->add('GET', '/public/usuarios', [
    'controller' => UsuarioController::class,
    'action'     => 'getAllUsuarios',
]);

$router->add('GET', '/public/usuarios/{id}', [
    'controller' => UsuarioController::class,
    'action'     => 'getUsuarioById',
]);

$router->add('POST', '/public/usuarios', [
    'controller' => UsuarioController::class,
    'action'     => 'createUsuario',
]);

$router->add('PUT', '/public/usuarios/{id}', [
    'controller' => UsuarioController::class,
    'action'     => 'updateUsuarioById',
]);

$router->add('DELETE', '/public/usuarios/{id}', [
    'controller' => UsuarioController::class,
    'action'     => 'deleteUsuarioById',
]);

$router->add('GET', '/public/videojuegos', [
    'controller' => VideojuegoController::class,
    'action'     => 'getAllVideojuegos',
]);

$router->add('GET', '/public/videojuegos/{id}', [
    'controller' => VideojuegoController::class,
    'action'     => 'getVideojuegoById',
]);

$router->add('POST', '/public/videojuegos', [
    'controller' => VideojuegoController::class,
    'action'     => 'createVideojuego',
]);

$router->add('PUT', '/public/videojuegos/{id}', [
    'controller' => VideojuegoController::class,
    'action'     => 'updateVideojuegoById',
]);

$router->add('DELETE', '/public/videojuegos/{id}', [
    'controller' => VideojuegoController::class,
    'action'     => 'deleteVideojuegoById',
]);

$url = $_SERVER['QUERY_STRING'];
$method = $_SERVER['REQUEST_METHOD'];
$request = [
    'HTTP' => $method,
    'path' => $url
];

try {
    if (!$router->matchRoutes($request)) {
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        exit;
    }

    $routeParams = $router->getParams();
    $controllerClass = $routeParams['controller'];
    $action = $routeParams['action'];
    $id = $routeParams['id'] ?? null;

    $controller = new $controllerClass();

    $args = [];

    if (in_array($method, ['POST', 'PUT'], true)) {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
    } else {
        $body = null;
    }

    if ($id !== null) {
        $args[] = $id;
    }
    if ($body !== null) {
        $args[] = $body;
    }

    if (!method_exists($controller, $action)) {
        http_response_code(404);
        echo json_encode(['error' => 'Method not found']);
        exit;
    }

    $response = call_user_func_array([$controller, $action], $args);

    if (is_string($response)) {
        echo $response;
    } else {
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }
} catch(\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error'   => 'Internal Server Error',
        'message' => $e->getMessage(),
    ]);
}