<?php

namespace Core\Container;

use Closure;
use ReflectionClass;

/**
 * DI Container - manages dependency injection and service registration
 * Demonstrates Dependency Inversion principle
 */
class Container
{
    private array $bindings = [];
    private array $singletons = [];

    public function bind(string $abstract, string|Closure $concrete): self
    {
        $this->bindings[$abstract] = $concrete;
        return $this;
    }

    public function singleton(string $abstract, string|Closure $concrete): self
    {
        $this->bind($abstract, $concrete);
        $this->singletons[$abstract] = true;
        return $this;
    }

    public function make(string $abstract): mixed
    {
        // Return singleton if already instantiated
        if (isset($this->singletons[$abstract])) {
            static $instances = [];
            if (isset($instances[$abstract])) {
                return $instances[$abstract];
            }
        }

        $concrete = $this->bindings[$abstract] ?? $abstract;

        if ($concrete instanceof Closure) {
            $instance = $concrete($this);
        } else {
            $instance = $this->resolve($concrete);
        }

        if (isset($this->singletons[$abstract])) {
            $instances[$abstract] = $instance;
        }

        return $instance;
    }

    private function resolve(string $concrete): object
    {
        $reflection = new ReflectionClass($concrete);

        if (!$reflection->isInstantiable()) {
            throw new \Exception("Class {$concrete} cannot be instantiated");
        }

        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $concrete();
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $parameter) {
            $paramType = $parameter->getType();

            if ($paramType === null) {
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                } else {
                    throw new \Exception("Cannot resolve parameter {$parameter->getName()}");
                }
            } else {
                $paramClassName = $paramType->getName();
                $dependencies[] = $this->make($paramClassName);
            }
        }

        return $reflection->newInstanceArgs($dependencies);
    }

    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]);
    }
}
