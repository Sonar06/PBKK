<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\AuthController;

/**
 * @var RouteCollection $routes
 */

// Landing Page / Homepage
$routes->get('/', 'HomeController::index');

// Placeholder rute navigasi & fitur selanjutnya
$routes->get('catalog', 'ProductController::index');
$routes->get('product/(:segment)', 'ProductController::detail/$1');
$routes->get('cart', 'CartController::index');

// Authentication
$routes->get('register', [AuthController::class, 'register']);
$routes->post('register', [AuthController::class, 'store']);
$routes->get('login', [AuthController::class, 'login']);
$routes->post('login', [AuthController::class, 'authenticate']);
$routes->get('logout', [AuthController::class, 'logout']);
$routes->post('logout', [AuthController::class, 'logout']);

// Rute Admin & Operator (Product & Category Management)
$routes->group('admin', [
    'filter' => 'auth:admin,operator'
], static function ($routes) {
    // CRUD Produk
    $routes->get('products', [ProductController::class, 'index']);
    $routes->get('products/create', [ProductController::class, 'create']);
    $routes->post('products/store', [ProductController::class, 'store']);
    $routes->get('products/edit/(:num)', [ProductController::class, 'edit']);
    $routes->post('products/update/(:num)', [ProductController::class, 'update']);
    $routes->post('products/delete/(:num)', [ProductController::class, 'delete']);

    // CRUD Kategori
    $routes->get('categories', [CategoryController::class, 'index']);
    $routes->get('categories/create', [CategoryController::class, 'create']);
    $routes->post('categories/store', [CategoryController::class, 'store']);
    $routes->get('categories/edit/(:num)', [CategoryController::class, 'edit']);
    $routes->post('categories/update/(:num)', [CategoryController::class, 'update']);
    $routes->post('categories/delete/(:num)', [CategoryController::class, 'delete']);
});

// Rute helper sementara untuk simulasi login saat testing modul ini
$routes->get('dev-login/(:alpha)', function ($role) {
    session()->set(['isLoggedIn' => true, 'role' => $role]);
    return redirect()->to('/admin/products')->with('success', "Login simulasi sebagai $role berhasil.");
});
$routes->get('dev-logout', function () {
    session()->destroy();
    return redirect()->to('/');
});