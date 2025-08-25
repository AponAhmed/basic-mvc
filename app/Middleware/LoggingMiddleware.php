<?php
declare(strict_types=1);

namespace App\Middleware;

use Closure;
use Psr\Container\ContainerInterface;

class LoggingMiddleware implements MiddlewareInterface
{
    public function handle(ContainerInterface $container, Closure $next): mixed
    {
        error_log("➡ Incoming request: " . $_SERVER['REQUEST_METHOD'] . " " . $_SERVER['REQUEST_URI']);
        $response = $next($container);
        error_log("⬅ Response sent.");
        return $response;
    }
}
