<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Barang::index');

$routes->get('/add', 'Barang::add');
$routes->post('/store', 'Barang::store');

$routes->get('/edit/(:num)', 'Barang::edit/$1');
$routes->post('/update/(:num)', 'Barang::update/$1');

$routes->get('/delete/(:num)', 'Barang::delete/$1');
