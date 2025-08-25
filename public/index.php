<?php
declare(strict_types=1);

[$container, $router] = require __DIR__ . '/../bootstrap/app.php';

// Dispatch request
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $container);
