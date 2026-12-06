<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================
// DASHBOARD
// =========================
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// =========================
// AUTH (LOGIN & LOGOUT)
// =========================
$routes->get('login', 'UsersAuth::index');
$routes->post('login', 'UsersAuth::login');
$routes->get('logout', 'UsersAuth::logout');

$routes->group('auth', function ($routes) {
    $routes->get('/', 'UsersAuth::index');
    $routes->post('login', 'UsersAuth::login');
    $routes->get('logout', 'UsersAuth::logout');
});

// =========================
// PEMILIK
// =========================
$routes->group('pemilik', function ($routes) {
    $routes->get('/', 'Pemilik::index');
    $routes->get('create', 'Pemilik::create');
    $routes->post('store', 'Pemilik::store');
    $routes->get('edit/(:num)', 'Pemilik::edit/$1');
    $routes->post('update/(:num)', 'Pemilik::update/$1');
    $routes->get('delete/(:num)', 'Pemilik::delete/$1');
});

// =========================
// HEWAN
// =========================
$routes->group('hewan', function ($routes) {
    $routes->get('/', 'Hewan::index');
    $routes->get('create', 'Hewan::create');
    $routes->post('store', 'Hewan::store');
    $routes->get('edit/(:num)', 'Hewan::edit/$1');
    $routes->post('update/(:num)', 'Hewan::update/$1');
    $routes->get('delete/(:num)', 'Hewan::delete/$1');

    // Rute lama (tetap disimpan agar tidak bentrok)
    $routes->get('index/(:num)', 'Hewan::index/$1');
    $routes->match(['get', 'post'], 'tambah/(:num)', 'Hewan::tambah/$1');
    $routes->post('simpan', 'Hewan::simpan');
    $routes->get('detail/(:num)', 'Hewan::detail/$1');
    $routes->match(['get', 'post'], 'ubah/(:num)', 'Hewan::ubah/$1');
    $routes->post('update_lama/(:num)', 'Hewan::update/$1');
    $routes->get('hapus/(:num)', 'Hewan::hapus/$1');
});

// =========================
// DOKTER
// =========================
$routes->group('dokter', function ($routes) {
    $routes->get('/', 'Dokter::index');
    $routes->get('create', 'Dokter::create');
    $routes->post('store', 'Dokter::store');
    $routes->get('edit/(:num)', 'Dokter::edit/$1');
    $routes->post('update/(:num)', 'Dokter::update/$1');
    $routes->get('delete/(:num)', 'Dokter::delete/$1');

    // Rute lama
    $routes->match(['get', 'post'], 'tambah', 'Dokter::tambah');
    $routes->match(['get', 'post'], 'ubah/(:num)', 'Dokter::ubah/$1');
    $routes->get('hapus/(:num)', 'Dokter::hapus/$1');
});

// =========================
// OBAT
// =========================
$routes->group('obat', function ($routes) {
    $routes->get('/', 'Obat::index');
    $routes->get('create', 'Obat::create');
    $routes->post('store', 'Obat::store');
    $routes->get('edit/(:num)', 'Obat::edit/$1');
    $routes->post('update/(:num)', 'Obat::update/$1');
    $routes->get('delete/(:num)', 'Obat::delete/$1');

    // Rute lama
    $routes->match(['get', 'post'], 'tambah', 'Obat::tambah');
    $routes->match(['get', 'post'], 'ubah/(:num)', 'Obat::ubah/$1');
    $routes->get('hapus/(:num)', 'Obat::hapus/$1');
});

// =========================
// REKAM MEDIS
// =========================
$routes->group('rekam_medis', function ($routes) {
    $routes->get('/', 'RekamMedis::index');
    $routes->get('create', 'RekamMedis::create');
    $routes->post('store', 'RekamMedis::store');
    $routes->get('edit/(:num)', 'RekamMedis::edit/$1');
    $routes->post('update/(:num)', 'RekamMedis::update/$1');
    $routes->get('delete/(:num)', 'RekamMedis::delete/$1');
});

$routes->group('rekammedis', function ($routes) {
    $routes->get('/', 'RekamMedis::index');
    $routes->match(['get', 'post'], 'tambah', 'RekamMedis::tambah');
    $routes->match(['get', 'post'], 'ubah/(:num)', 'RekamMedis::ubah/$1');
    $routes->get('hapus/(:num)', 'RekamMedis::hapus/$1');
});

// =========================
// PEMBAYARAN & DETAIL OBAT
// =========================
$routes->group('pembayaran', function ($routes) {
    $routes->get('/', 'Pembayaran::index');
    $routes->match(['get', 'post'], 'tambah', 'Pembayaran::tambah');
    $routes->match(['get', 'post'], 'ubah/(:num)', 'Pembayaran::ubah/$1');
    $routes->get('hapus/(:num)', 'Pembayaran::hapus/$1');
    $routes->get('detail/(:num)', 'Pembayaran::detail/$1');
});

$routes->group('detailobat', function ($routes) {
    $routes->get('/', 'DetailObat::index');
    $routes->match(['get', 'post'], 'tambah', 'DetailObat::tambah');
    $routes->match(['get', 'post'], 'ubah/(:num)', 'DetailObat::ubah/$1');
    $routes->get('hapus/(:num)', 'DetailObat::hapus/$1');
});

// =========================
// PENGGUNA, PETUGAS & ANTRIAN
// =========================
$routes->group('pengguna', function ($routes) {
    $routes->get('/', 'Pengguna::index');
    $routes->add('tambah', 'Pengguna::tambah');
    $routes->add('ubah/(:num)', 'Pengguna::ubah/$1');
    $routes->get('hapus/(:num)', 'Pengguna::hapus/$1');
});

$routes->group('petugas', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'PetugasController::dashboard', ['filter' => 'role:petugas']);
    $routes->get('antrian', 'PetugasController::antrian', ['filter' => 'role:petugas']);
    $routes->get('panggil', 'PetugasController::panggilAntrian', ['filter' => 'role:petugas']);
    $routes->get('riwayat', 'PetugasController::riwayat', ['filter' => 'role:petugas']);
});

$routes->get('/antrian', 'Antrian::index');
$routes->get('/antrian/ambil', 'Antrian::ambil');
$routes->get('/antrian/selesai', 'Antrian::selesai');