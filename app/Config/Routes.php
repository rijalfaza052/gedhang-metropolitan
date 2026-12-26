<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Beranda::index');
$routes->get('/cek-toko', 'CekToko::index');
$routes->get('/menu', 'Katalog::index');
$routes->get('/menu/(:segment)', 'Katalog::produk/$1');

$routes->get('/keranjang', 'Keranjang::index');
$routes->post('/keranjang/tambah', 'Keranjang::tambah', ['filter' => 'throttle']);
$routes->post('/keranjang/ubah', 'Keranjang::ubah', ['filter' => 'throttle']);
$routes->post('/keranjang/hapus', 'Keranjang::hapus', ['filter' => 'throttle']);
$routes->post('/pesanan', 'Pesanan::buat', ['filter' => 'throttle']);
$routes->get('/pesanan/(:segment)/bayar', 'Pesanan::bayar/$1', ['filter' => 'throttle:20,60']);
$routes->get('/pesanan/(:segment)/status', 'Pesanan::status/$1', ['filter' => 'throttle:30,60']);
$routes->post('/webhook/midtrans', 'Webhook::midtrans');
$routes->get('/struk/(:segment)', 'Struk::index/$1');
$routes->get('/monitoring-pesanan', 'Riwayat::index');
$routes->get('/monitoring-pesanan/polling', 'Riwayat::polling');
$routes->addRedirect('/riwayat-pesanan', 'monitoring-pesanan', 301);
$routes->get('/admin/login', 'Admin\Auth::login');
$routes->post('/admin/login', 'Admin\Auth::prosesLogin', ['filter' => 'throttle:5,60']);
$routes->post('/admin/logout', 'Admin\Auth::logout');
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('pesanan', 'Admin\PesananAdmin::index');
    $routes->get('pesanan/polling', 'Admin\PesananAdmin::polling');
    $routes->get('pesanan/(:num)', 'Admin\PesananAdmin::detail/$1');
    $routes->post('pesanan/(:num)/status', 'Admin\PesananAdmin::ubahStatus/$1');
    $routes->post('pesanan/(:num)/ongkir', 'Admin\PesananAdmin::simpanOngkir/$1');
    $routes->get('laporan', 'Admin\Laporan::index');
    $routes->get('laporan/csv', 'Admin\Laporan::exportCsv');
    $routes->get('menu', 'Admin\MenuAdmin::index');
    $routes->post('produk/(:num)', 'Admin\MenuAdmin::simpanProduk/$1');
    $routes->post('menu/tambah', 'Admin\MenuAdmin::tambah');
    $routes->post('menu/(:num)', 'Admin\MenuAdmin::simpan/$1');
    $routes->post('menu/hapus/(:num)', 'Admin\MenuAdmin::hapus/$1');
    $routes->get('pengaturan', 'Admin\PengaturanAdmin::index');
    $routes->post('pengaturan', 'Admin\PengaturanAdmin::simpan');
});