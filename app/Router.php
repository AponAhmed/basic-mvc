<?php
declare(strict_types=1);

namespace App;

use App\Middleware\MiddlewareInterface;
use App\Http\Request;
use App\Http\Response;
use Closure;
use ReflectionMethod;
use ReflectionParameter;

class Router
{
    private array $routes = [];
    private array $middleware = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function middleware(array $middlewares): void
    {
        $this->middleware = array_merge($this->middleware, $middlewares);
    }

    public function dispatch(string $method, string $uri, Container $container): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        // Build middleware stack
        $pipeline = array_reduce(
            array_reverse($this->middleware),
            fn(Closure $next, string $middlewareClass) =>
                function (Container $c) use ($middlewareClass, $next) {
                    /** @var MiddlewareInterface $mw */
                    $mw = $c->get($middlewareClass);
                    return $mw->handle($c, $next);
                },
            function (Container $c) use ($handler) {
                $request = Request::capture();

                // If handler is [Controller::class, 'method']
                if (is_array($handler) && is_string($handler[0])) {
                    [$controllerClass, $method] = $handler;
                    $controller = $c->get($controllerClass);

                    // Use reflection to resolve method parameters
                    $refMethod = new ReflectionMethod($controller, $method);
                    $args = array_map(
                        function (ReflectionParameter $param) use ($c, $request) {
                            $type = $param->getType()?->getName();
                            if ($type === Request::class) {
                                return $request;
                            }
                            if ($type && class_exists($type)) {
                                return $c->get($type);
                            }
                            return $param->isDefaultValueAvailable()
                                ? $param->getDefaultValue()
                                : null;
                        },
                        $refMethod->getParameters()
                    );

                    $response = $refMethod->invokeArgs($controller, $args);

                    if ($response instanceof Response) {
                        $response->send();
                        return null;
                    }

                    return $response;
                }

                // Closure handler (inject Request if it expects it)
                if (is_callable($handler)) {
                    return $handler($request);
                }

                return null;
            }
        );

        echo $pipeline($container);
    }
}
