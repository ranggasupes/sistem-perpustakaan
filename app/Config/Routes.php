<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::login');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::prosesLogin');
$routes->post('/logout', 'AuthController::logout');

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('kategori', 'Admin\KategoriController::index');
    $routes->post('kategori/simpan', 'Admin\KategoriController::simpan');
    $routes->post('kategori/update/(:num)', 'Admin\KategoriController::update/$1');
    $routes->post('kategori/hapus/(:num)', 'Admin\KategoriController::hapus/$1');

    $routes->get('buku', 'Admin\BukuController::index');
    $routes->post('buku/simpan', 'Admin\BukuController::simpan');
    $routes->post('buku/update/(:num)', 'Admin\BukuController::update/$1');
    $routes->post('buku/hapus/(:num)', 'Admin\BukuController::hapus/$1');

    $routes->get('anggota', 'Admin\AnggotaController::index');
    $routes->post('anggota/simpan', 'Admin\AnggotaController::simpan');
    $routes->post('anggota/update/(:num)', 'Admin\AnggotaController::update/$1');
    $routes->post('anggota/hapus/(:num)', 'Admin\AnggotaController::hapus/$1');

    $routes->get('peminjaman', 'Admin\PeminjamanController::index');
    $routes->get('pengembalian', 'Admin\PeminjamanController::pengembalian');
    $routes->post('peminjaman/setujui/(:num)', 'Admin\PeminjamanController::setujui/$1');
    $routes->post('peminjaman/tolak/(:num)', 'Admin\PeminjamanController::tolak/$1');
    $routes->post('peminjaman/kembalikan/(:num)', 'Admin\PeminjamanController::kembalikan/$1');

    $routes->get('laporan', 'Admin\LaporanController::index');
    $routes->get('laporan/export', 'Admin\LaporanController::export');

    $routes->get('log', 'Admin\LogController::index');
});

$routes->group('anggota', ['filter' => 'auth:anggota'], static function ($routes) {
    $routes->get('dashboard', 'Anggota\DashboardController::index');

    $routes->get('katalog', 'Anggota\KatalogController::index');
    $routes->get('katalog/(:num)', 'Anggota\KatalogController::detail/$1');

    $routes->get('peminjaman', 'Anggota\PeminjamanController::index');
    $routes->post('peminjaman/ajukan/(:num)', 'Anggota\PeminjamanController::ajukan/$1');
    $routes->post('peminjaman/batal/(:num)', 'Anggota\PeminjamanController::batal/$1');
});
