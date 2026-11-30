<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

use App\Controllers\Pages;
use App\Controllers\News;

$routes->get('books', 'Books::index');//[Books::class, 'index']);      

$routes->get('books/new', 'Books::new');
$routes->post('books', 'Books::create');

$routes->get('books/(:segment)', 'Books::show'); 

$routes->get('pages', [Pages::class, 'index']);
$routes->get('(:segment)', [Pages::class, 'view']);

$routes->get('books/edit/(:segment)', 'Books::edit/$1');
$routes->put('books/update/(:segment)', 'Books::update/$1');
$routes->post('books/update/(:segment)', 'Books::update/$1');

$routes->get('books/delete/(:segment)', 'Books::delete/$1');
