<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->resource('User');
$routes->get('studentmarks', 'Studentmarks::index');
$routes->post('studentmarks/add', 'Studentmarks::add');
$routes->get('studentmarks/edit/(:num)', 'Studentmarks::edit/$1');
$routes->post('studentmarks/update/(:num)', 'Studentmarks::update/$1');
$routes->get('studentmarks/delete/(:num)', 'Studentmarks::delete/$1');