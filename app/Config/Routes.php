<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Gedung
    $routes->get('gedung', 'Gedung::index');
    $routes->get('gedung/create', 'Gedung::create');
    $routes->post('gedung', 'Gedung::store');
    $routes->get('gedung/(:num)/edit', 'Gedung::edit/$1');
    $routes->post('gedung/(:num)', 'Gedung::update/$1');
    $routes->post('gedung/(:num)/delete', 'Gedung::delete/$1');

    // Kamar
    $routes->get('kamar', 'Kamar::index');
    $routes->get('kamar/create', 'Kamar::create');
    $routes->post('kamar', 'Kamar::store');
    $routes->get('kamar/(:num)/edit', 'Kamar::edit/$1');
    $routes->post('kamar/(:num)', 'Kamar::update/$1');
    $routes->post('kamar/(:num)/delete', 'Kamar::delete/$1');

    // Penyewa
    $routes->get('penyewa', 'Penyewa::index');
    $routes->get('penyewa/create', 'Penyewa::create');
    $routes->post('penyewa', 'Penyewa::store');
    $routes->get('penyewa/(:num)/edit', 'Penyewa::edit/$1');
    $routes->post('penyewa/(:num)', 'Penyewa::update/$1');
    $routes->post('penyewa/(:num)/delete', 'Penyewa::delete/$1');

    // Kontrak
    $routes->get('kontrak', 'Kontrak::index');
    $routes->get('kontrak/create', 'Kontrak::create');
    $routes->post('kontrak', 'Kontrak::store');
    $routes->get('kontrak/(:num)/edit', 'Kontrak::edit/$1');
    $routes->post('kontrak/(:num)', 'Kontrak::update/$1');
    $routes->get('kontrak/(:num)/akhiri', 'Kontrak::akhiri/$1');

    // Tagihan
    $routes->get('tagihan', 'Tagihan::index');
    $routes->get('tagihan/generate', 'Tagihan::generateForm');
    $routes->post('tagihan/generate', 'Tagihan::generate');
    $routes->get('tagihan/(:num)', 'Tagihan::detail/$1');
    $routes->post('tagihan/(:num)/bayar', 'Tagihan::bayar/$1');

    // Laporan
    $routes->get('laporan', 'Laporan::index');
});
