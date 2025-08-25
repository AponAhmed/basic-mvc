<?php
declare(strict_types=1);

use App\Controller\PageController;

/** @var \App\Router $router */

$router->get('/', [PageController::class, 'index']);
$router->get('/about', [PageController::class, 'about']);
$router->get('/api', [PageController::class, 'api']);

