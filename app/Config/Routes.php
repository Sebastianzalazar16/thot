<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');
$routes->post('login', 'Login::validar');

$routes->get('/libros', 'Libros::index');
$routes->get('/libros/crear', 'Libros::crear');
$routes->post('/libros/guardar', 'Libros::guardar');
$routes->get('/libros/editar/(:num)', 'Libros::editar/$1');
$routes->post('/libros/actualizar/(:num)', 'Libros::actualizar/$1');
$routes->get('/libros/eliminar/(:num)', 'Libros::eliminar/$1');

$routes->get('/historial', 'Historial::index');

$routes->get('logout','Login::logout');

$routes->get('/dashboard', 'Dashboard::index');