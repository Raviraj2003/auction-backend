<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('auth', function($routes) {
    $routes->post('register', 'AuthController::register');
    $routes->post('login', 'AuthController::login');
});

$routes->group('credentials', function($routes) {
    $routes->get('', 'ClientCredentialController::index');            // List all
    $routes->post('create', 'ClientCredentialController::create');     // Create
    $routes->get('(:any)', 'ClientCredentialController::show/$1');     // Get one
    $routes->put('(:any)', 'ClientCredentialController::update/$1');   // Update
    $routes->delete('(:any)', 'ClientCredentialController::delete/$1'); // Delete
    $routes->post('login', 'ClientCredentialController::login');       // Client login
});

