<?php
declare(strict_types=1);

class Router{
    private array $routes = [];

    public function get(string $uri, array $action): void{
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, array $action): void {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // var_dump($method);
        // var_dump($uri);
        
        $action = $this->routes[$method][$uri] ?? null;
        //var_dump($action);

        if($action === null){
            http_response_code(404);
            echo "404 - Halaman tidak ditemukan";
            return;
        }

        [$controller, $controllerMethod] = $action;
        $controllerInstance = new $controller();
        $controllerInstance->$controllerMethod();
    }

}