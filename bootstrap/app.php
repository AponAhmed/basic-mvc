<?php

declare(strict_types=1);

use App\Asset;
use App\Container;
use App\Helpers;
use App\Router;
use App\Middleware\LoggingMiddleware;
use App\Middleware\AuthMiddleware;
use App\View;
use App\Vite;

require __DIR__ . '/../vendor/autoload.php';


$isDev = ($_ENV['APP_ENV'] ?? 'production') === 'development';
Vite::setDevMode(false);

// Container with autowiring
$container = new Container();
// Router
$router = new Router();


View::setBasePath(__DIR__ . '/../resources/views');
// Example global data
View::share('appName', 'My MVC App');
View::share('year', date('Y'));


// Global middleware (applied to all routes)
$router->middleware([
    //LoggingMiddleware::class,
    //AuthMiddleware::class,
]);

// Load route definitions
require __DIR__ . '/../routes/web.php';

return [$container, $router];
