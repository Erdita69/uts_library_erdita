<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Halaman Utama (Bisa diarahkan ke daftar buku langsung)
$routes->get('/', 'BookController::index');

// 2. Route CRUD Books (Sesuai instruksi soal: Route - books)
$routes->group('books', function($routes) {
    $routes->get('/', 'BookController::index');          // Tampil Semua Data
    $routes->get('create', 'BookController::create');    // Form Tambah
    $routes->post('store', 'BookController::store');     // Proses Simpan Tambah
    $routes->get('edit/(:num)', 'BookController::edit/$1'); // Form Edit
    $routes->post('update/(:num)', 'BookController::update/$1'); // Proses Update
    $routes->get('delete/(:num)', 'BookController::delete/$1'); // Proses Hapus
});