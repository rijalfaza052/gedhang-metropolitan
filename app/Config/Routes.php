<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Beranda::index');
$routes->get('/cek-toko', 'CekToko::index');
$routes->get('/menu', 'Katalog::index');
$routes->get('/menu/(:segment)', 'Katalog::produk/$1');

$routes->get('/keranjang', 'Keranjang::index');
$routes->post('/keranjang/tambah', 'Keranjang::tambah');
$routes->post('/keranjang/ubah', 'Keranjang::ubah');
$routes->post('/keranjang/hapus', 'Keranjang::hapus');