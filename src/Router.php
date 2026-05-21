<?php

namespace MVC;

class Router {

    protected $routes = [];

    public function addRoute($route, $controller, $action) {

        $this->routes[$route] = [
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch($uri) {

        $uri = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$uri])) {

            $controller = $this->routes[$uri]['controller'];
            $action = $this->routes[$uri]['action'];

            $controller = new $controller();
            $controller->$action();

        } else {

            throw new \Exception("No route found for URI: $uri");
        }
    }
}
