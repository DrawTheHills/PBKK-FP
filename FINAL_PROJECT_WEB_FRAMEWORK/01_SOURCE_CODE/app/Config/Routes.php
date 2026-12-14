<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('media/(:segment)/(:segment)', 'MediaController::show/$1/$2');
$routes->get('uji-skor', 'UjiSkorController::index');

// Rute Autentikasi (Publik)
$routes->get('masuk', 'AuthController::loginForm');
$routes->post('masuk', 'AuthController::login');
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');

$routes->get('daftar', 'AuthController::registerForm');
$routes->post('daftar', 'AuthController::register');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');

$routes->post('keluar', 'AuthController::logout');
$routes->post('logout', 'AuthController::logout');

// Grup Rute Pelamar
$routes->group('pelamar', ['filter' => 'role:candidate'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Pelamar\DashboardController::index');
    $routes->get('profil', 'Pelamar\ProfilController::index');
    $routes->post('profil/biodata', 'Pelamar\ProfilController::saveBiodata');
    $routes->post('profil/kuesioner', 'Pelamar\ProfilController::saveKuesioner');
    $routes->post('profil/nonaktifkan-akun', 'Pelamar\ProfilController::deactivateAccount');
    $routes->get('match', 'Pelamar\MatchController::index');
    $routes->get('lamaran', 'Pelamar\LamaranController::index');
    $routes->get('lamaran/(:num)', 'Pelamar\LamaranController::show/$1');
    $routes->post('lamaran/(:num)/batal', 'Pelamar\LamaranController::cancel/$1');
});

// Grup Rute Deck Pelamar (wajib profil & kuesioner lengkap)
$routes->group('pelamar/deck', ['filter' => ['role:candidate', 'profil_lengkap']], static function (RouteCollection $routes) {
    $routes->get('/', 'Pelamar\DeckController::index');
    $routes->get('cards', 'Pelamar\DeckController::cards');
    $routes->post('swipe', 'Pelamar\DeckController::swipe');
});

// Grup Rute Rekruter
$routes->group('rekruter', ['filter' => 'role:recruiter'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Rekruter\DashboardController::index');
    $routes->get('perusahaan', 'Rekruter\PerusahaanController::index');
    $routes->post('perusahaan/simpan', 'Rekruter\PerusahaanController::save');

    $routes->get('lowongan', 'Rekruter\LowonganController::index');
    $routes->get('lowongan/tambah', 'Rekruter\LowonganController::create');
    $routes->post('lowongan/simpan', 'Rekruter\LowonganController::store');
    $routes->get('lowongan/(:num)/ubah', 'Rekruter\LowonganController::edit/$1');
    $routes->post('lowongan/(:num)/perbarui', 'Rekruter\LowonganController::update/$1');
    $routes->post('lowongan/(:num)/arsipkan', 'Rekruter\LowonganController::archive/$1');

    $routes->get('deck', 'Rekruter\DeckController::index');
    $routes->get('deck/(:num)', 'Rekruter\DeckController::index/$1');
    $routes->get('deck/(:num)/cards', 'Rekruter\DeckController::cards/$1');
    $routes->post('deck/(:num)/swipe', 'Rekruter\DeckController::swipe/$1');
    $routes->get('match', 'Rekruter\MatchController::index');
    $routes->get('lamaran', 'Rekruter\LamaranController::index');
    $routes->get('lamaran/(:num)', 'Rekruter\LamaranController::show/$1');
    $routes->post('lamaran/(:num)/status', 'Rekruter\LamaranController::updateStatus/$1');
    $routes->get('laporan', 'Rekruter\LaporanController::index');
    $routes->get('laporan/ekspor-csv', 'Rekruter\LaporanController::exportCsv');
});

// Grup Rute Admin
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('pengguna', 'Admin\PenggunaController::index');
    $routes->post('pengguna/(:num)/toggle-status', 'Admin\PenggunaController::toggleStatus/$1');

    $routes->get('perusahaan', 'Admin\PerusahaanController::index');
    $routes->post('perusahaan/(:num)/verifikasi', 'Admin\PerusahaanController::verify/$1');
    $routes->post('perusahaan/(:num)/cabut-verifikasi', 'Admin\PerusahaanController::revoke/$1');

    $routes->get('kategori', 'Admin\KategoriController::index');
    $routes->get('kategori/tambah', 'Admin\KategoriController::create');
    $routes->post('kategori/simpan', 'Admin\KategoriController::store');
    $routes->get('kategori/(:num)/ubah', 'Admin\KategoriController::edit/$1');
    $routes->post('kategori/(:num)/perbarui', 'Admin\KategoriController::update/$1');
    $routes->post('kategori/(:num)/hapus', 'Admin\KategoriController::delete/$1');

    $routes->get('keterampilan', 'Admin\KeterampilanController::index');
    $routes->get('keterampilan/tambah', 'Admin\KeterampilanController::create');
    $routes->post('keterampilan/simpan', 'Admin\KeterampilanController::store');
    $routes->get('keterampilan/(:num)/ubah', 'Admin\KeterampilanController::edit/$1');
    $routes->post('keterampilan/(:num)/perbarui', 'Admin\KeterampilanController::update/$1');
    $routes->post('keterampilan/(:num)/hapus', 'Admin\KeterampilanController::delete/$1');
});
