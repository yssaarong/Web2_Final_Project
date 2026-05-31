<?php

namespace Core;

use Core\Container\Container;
use Core\Http\Request;
use Core\Http\Response;
use Core\Http\Router;

/**
 * Main Application class - bootstraps the framework
 * Coordinates between components
 */
class Application
{
    private Container $container;
    private Router $router;
    private Request $request;
    private Response $response;

    public function __construct()
    {
        $this->container = new Container();
        $this->router = new Router();
        $this->request = Request::fromGlobals();
        $this->response = new Response();

        $this->registerCoreBindings();
    }

    private function registerCoreBindings(): void
    {
        $this->container->singleton(Container::class, fn() => $this->container);
        $this->container->singleton(Router::class, fn() => $this->router);
        $this->container->singleton(Request::class, fn() => $this->request);
        $this->container->singleton(Response::class, fn() => $this->response);
    }

    public function bind(string $abstract, string|callable $concrete): self
    {
        $this->container->bind($abstract, $concrete);
        return $this;
    }

    public function singleton(string $abstract, string|callable $concrete): self
    {
        $this->container->singleton($abstract, $concrete);
        return $this;
    }

    public function make(string $abstract): mixed
    {
        return $this->container->make($abstract);
    }

    public function getRouter(): Router
    {
        return $this->router;
    }

    public function getContainer(): Container
    {
        return $this->container;
    }

    public function run(): void
    {
        $route = $this->router->resolve($this->request);

        if ($route === null) {
            $this->response->setStatusCode(404);
            $this->response->setBody('404 Not Found');
            $this->response->send();
            return;
        }

        $controller = $route['controller'] ?? null;
        $action = $route['action'] ?? null;
        $params = $route['params'] ?? [];

        if ($controller === null || $action === null) {
            $this->response->setStatusCode(500);
            $this->response->setBody('Invalid route configuration');
            $this->response->send();
            return;
        }

        try {
            $controllerInstance = $this->container->make($controller);
            $result = $controllerInstance->$action($this->request, $this->response, $params);

            if ($result !== null && !$this->response->getBody()) {
                $this->response->setBody($result);
            }

            $this->response->send();
        } catch (\Exception $e) {
            $this->response->setStatusCode(500);
            $this->response->setBody('Internal Server Error: ' . $e->getMessage());
            $this->response->send();
        }
    }
}
