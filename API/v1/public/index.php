<?php
require __DIR__ . '/../vendor/autoload.php';

use App\core\Router;
use App\core\ApiResponse;

$url = $_GET['url'] ?? '';

$urlArray  = [
    'HTTP' => $_SERVER['REQUEST_METHOD'],
    'path' => '/' . $url,
];

// Registramos las rutas
$router = new Router();

// GET
$router->add('GET', '/libros', [
    'controller'    => 'LibroController',
    'action'        => 'index',
]);

$router->add('GET', '/libros/{isbn}', [
    'controller'    => 'LibroController',
    'action'        => 'show',
]);

// POST
$router->add('POST', '/libros', [
    'controller'    => 'LibroController',
    'action'        => 'store',
]);

// PUT
$router->add('PUT', '/libros/{isbn}', [
    'controller'    => 'LibroController',
    'action'        => 'update',
]);

// DELETE
$router->add('DELETE', '/libros/{isbn}', [
    'controller'    => 'LibroController',
    'action'        => 'destroy',
]);

// Llamamos a matchRoutes() para comprobar si coinciden las rutas
if ($router->matchRoutes($urlArray)) {
    $params = $router->getParams();
    $controllerName = 'App\\controllers\\' . $params['controller'];
    $controller = new $controllerName();
    $action = $params['action'];

    if (!empty($params['isbn'])) {
        $controller->$action($params['isbn']);
    } else {
        $controller->$action();
    }
} else {
    http_response_code(404);
    ApiResponse::error(404, 'Ruta no encontrada');
}