<?php

use App\Controllers\TaskController;
use App\Controllers\HomeController;

return function ($router) {
    // Home routes
    $router->get('/', [
        'controller' => HomeController::class,
        'action' => 'index'
    ]);

    // Task routes
    $router->get('/tasks', [
        'controller' => TaskController::class,
        'action' => 'index'
    ]);

    $router->get('/tasks/create', [
        'controller' => TaskController::class,
        'action' => 'create'
    ]);

    $router->post('/tasks', [
        'controller' => TaskController::class,
        'action' => 'store'
    ]);

    $router->get('/tasks/{id}', [
        'controller' => TaskController::class,
        'action' => 'show'
    ]);

    $router->get('/tasks/{id}/edit', [
        'controller' => TaskController::class,
        'action' => 'edit'
    ]);

    $router->post('/tasks/{id}', [
        'controller' => TaskController::class,
        'action' => 'update'
    ]);

    $router->put('/tasks/{id}', [
        'controller' => TaskController::class,
        'action' => 'update'
    ]);

    $router->delete('/tasks/{id}', [
        'controller' => TaskController::class,
        'action' => 'delete'
    ]);

    $router->post('/tasks/{id}/delete', [
        'controller' => TaskController::class,
        'action' => 'delete'
    ]);
};
