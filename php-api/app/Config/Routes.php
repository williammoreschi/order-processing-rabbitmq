<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('orders', 'Orders::create');
$routes->get('orders', 'Orders::list');
$routes->get('orders/(:segment)', 'Orders::get/$1');