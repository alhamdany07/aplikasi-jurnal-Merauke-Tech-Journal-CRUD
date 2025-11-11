<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home Routes
$routes->get('/', 'Home::index');
$routes->get('article/(:segment)', 'Home::detail/$1');

// Articles Management Routes (CRUD)
$routes->group('articles', function($routes) {
    $routes->get('/', 'Articles::index');
    $routes->get('create', 'Articles::create');
    $routes->post('store', 'Articles::store');
    $routes->get('edit/(:num)', 'Articles::edit/$1');
    $routes->post('update/(:num)', 'Articles::update/$1');
    $routes->get('delete/(:num)', 'Articles::delete/$1');
});