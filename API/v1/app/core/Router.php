<?php
namespace App\core;

// Clase Router
class Router {
    // Atributos
    protected $routes = [];
    protected $params = [];

    // Creamos la funcion add para añadir al array asociativo de routes las partes de las peticiones
    public function add($method, $route, $params) {
        $this->routes[] = [
            'method'    => $method,
            'route'     => $route,
            'params'    => $params
        ];
    }

    // Funcion que recorre rutas, compara método y patrón
    public function matchRoutes($url) {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $url['HTTP']) {
                continue;
            }

            // Creamos RegEx
            $pattern = str_replace('/', '\/', $route['route']);
            $pattern = str_replace('{isbn}', '([^\/]+)', $pattern);
            $pattern = '/^' . $pattern . '$/';

            // Comparamos con la URL
            if (preg_match($pattern, $url['path'], $matches)) {
                $this->params = $route['params'];
                $this->params['isbn'] = $matches[1] ?? null;
                return true;
            }
        }
        return false;
    }

    // Funcion para obtener los parametros
    public function getParams() {
        return $this->params;
    }
}