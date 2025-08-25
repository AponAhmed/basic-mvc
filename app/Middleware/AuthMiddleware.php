<?php
declare(strict_types=1);

namespace App\Middleware;

use Closure;
use Psr\Container\ContainerInterface;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(ContainerInterface $container, Closure $next): mixed
    {
        // Fake check: only allow /about if ?token=secret
        if ($_SERVER['REQUEST_URI'] === '/about' && ($_GET['token'] ?? '') !== 'secret') {
            http_response_code(403);
            return "403 Forbidden – Missing token.";
        }
        return $next($container);
    }
}
