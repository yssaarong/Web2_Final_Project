<?php

// This is the only file that requires the autoloader
require __DIR__ . '/../vendor/autoload.php';

use Core\Application;
use Core\Database\Connection;
use Core\Database\Model;
use Core\View\Engine;

// Create application instance
$app = new Application();

// Load configuration
$dbConfig = require __DIR__ . '/../config/database.php';

// Set up database connection
$connection = Connection::make($dbConfig);
Model::setConnection($connection);

// Register services in DI container
$app->singleton(Engine::class, fn() => new Engine(__DIR__ . '/../app/Views'));

// Load routes
$routeLoader = require __DIR__ . '/../routes/web.php';
$routeLoader($app->getRouter());

// Run application
$app->run();
