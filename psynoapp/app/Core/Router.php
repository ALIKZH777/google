<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function add($method, $route, $controller, $action) {
        $this->routes[$method][$route] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch($method, $uri) {
        if (isset($this->routes[$method][$uri])) {
            $controllerName = "App\\Controllers\\{$this->routes[$method][$uri]['controller']}";
            $action = $this->routes[$method][$uri]['action'];

            // Check if the controller class exists
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                // Check if the method exists in the controller
                if (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    $this->notFound();
                }
            } else {
                $this->notFound();
            }
        } else {
            $this->notFound();
        }
    }

    protected function notFound() {
        http_response_code(404);
        // You can create a dedicated 404 view
        echo "<h1>404 Page Not Found</h1>";
        exit;
    }
}
