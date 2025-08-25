<?php
declare(strict_types=1);

namespace App;

use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;
use ReflectionClass;
use ReflectionParameter;

class NotFound extends \Exception implements NotFoundExceptionInterface {}
class ContainerError extends \Exception implements ContainerExceptionInterface {}

class Container implements ContainerInterface
{
    private array $factories = [];
    private array $entries = [];

    public function __construct(array $definitions = [])
    {
        foreach ($definitions as $id => $def) {
            if (is_callable($def)) {
                $this->factories[$id] = $def;
            } else {
                $this->entries[$id] = $def;
            }
        }
    }

    public function get(string $id): mixed
    {
        if (isset($this->entries[$id])) {
            return $this->entries[$id];
        }
        if (isset($this->factories[$id])) {
            return $this->entries[$id] = ($this->factories[$id])($this);
        }

        // 👇 Autowiring fallback
        if (class_exists($id)) {
            return $this->entries[$id] = $this->autowire($id);
        }

        throw new NotFound("No entry found for '$id'");
    }

    public function has(string $id): bool
    {
        return isset($this->entries[$id]) || isset($this->factories[$id]) || class_exists($id);
    }

    private function autowire(string $class): object
    {
        try {
            $refClass = new ReflectionClass($class);

            $constructor = $refClass->getConstructor();
            if (!$constructor) {
                return new $class(); // no dependencies
            }

            $deps = array_map(
                fn(ReflectionParameter $param) =>
                    $this->get($param->getType()?->getName() ?? throw new ContainerError(
                        "Cannot resolve parameter \${$param->getName()} in $class"
                    )),
                $constructor->getParameters()
            );

            return $refClass->newInstanceArgs($deps);
        } catch (\Throwable $e) {
            throw new ContainerError("Error autowiring $class: " . $e->getMessage(), 0, $e);
        }
    }
}
