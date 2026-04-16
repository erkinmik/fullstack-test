<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('comments', function($routes) {
    $routes->get('/', [\App\Controllers\Comments\ShowListCommentsController::class, 'index']);
});

// Оформляю как API для получения данных по ajax
$routes->group('api', function ($routes) {
    $routes->get('comments', [\App\Controllers\Api\Comments\ShowCommentsController::class, 'index']);
    $routes->post('comments', [\App\Controllers\Api\Comments\CreateCommentsController::class, 'store']);
    $routes->delete('comments/(:num)', [\App\Controllers\Api\Comments\DeleteCommentsController::class, 'destroy']);
});

$routes->get('/', [\App\Controllers\Home::class, 'index']);