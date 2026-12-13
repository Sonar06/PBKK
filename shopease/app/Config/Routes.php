<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing Page / Homepage
$routes->get('/', 'HomeController::index');

// Placeholder rute navigasi & fitur selanjutnya
$routes->get('catalog', 'ProductController::index');
$routes->get('product/(:segment)', 'ProductController::detail/$1');
$routes->get('cart', 'CartController::index');
$routes->get('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');