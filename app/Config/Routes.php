<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('productos', 'Productos::index');                 // listado
$routes->get('productos/crear', 'Productos::create');          // formulario nuevo
$routes->post('productos', 'Productos::store');                // guardar

$routes->get('productos/(:num)/editar', 'Productos::edit/$1'); // formulario edición
$routes->post('productos/(:num)', 'Productos::update/$1');     // actualizar
$routes->post('productos/(:num)/eliminar', 'Productos::delete/$1'); // eliminar
