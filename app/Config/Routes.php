<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Routes for Index controller
$routes->get('/', 'Index::index');

// Routes for Users controller
$routes->get('users', 'Users::index');

// ...existing routes...
$routes->get('/products', 'Products::index');
$routes->get('/products/add', 'Products::add');
$routes->get('/products/edit/(:num)', 'Products::edit/$1');
$routes->get('/products/view/(:num)', 'Products::view/$1');
// ...existing routes...