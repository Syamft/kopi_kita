<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::tentang');

// Authentication
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// Protected Routes (Harus Login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Menu Kopi (Lihat & Cari bisa Admin & Kasir)
    $routes->get('menu', 'Menu::index');

    // CRUD Menu Kopi (Khusus Admin)
    $routes->get('menu/tambah', 'Menu::new', ['filter' => 'admin']);
    $routes->post('menu', 'Menu::create', ['filter' => 'admin']);
    $routes->get('menu/edit/(:num)', 'Menu::edit/$1', ['filter' => 'admin']);
    $routes->post('menu/update/(:num)', 'Menu::update/$1', ['filter' => 'admin']);
    $routes->post('menu/delete/(:num)', 'Menu::delete/$1', ['filter' => 'admin']);

    // Transaksi Kasir & Cetak Struk (Admin & Kasir)
    $routes->get('transaksi', 'Transaksi::index');
    $routes->post('transaksi', 'Transaksi::create');
    $routes->get('transaksi/struk/(:num)', 'Transaksi::struk/$1');

    // Laporan Penjualan & Best Seller (Khusus Admin)
    $routes->get('laporan', 'Laporan::index', ['filter' => 'admin']);
});