<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Variabel Filter
$authFilter = ['filter' => 'auth'];

// Variabel Role
$admin     = ['filter' => 'role:admin'];
$user     = ['filter' => 'role:user'];
$allRole   = ['filter' => 'role:admin, user'];

// Login
$routes->get('/login', 'Auth::login');
$routes->post('/proses-login', 'Auth::prosesLogin');
$routes->get('/logout', 'Auth::logout');

// Halaman utama
$routes->get('/', 'Home::index', $authFilter);
$routes->get('/dashboard', 'Home::index', $authFilter);

$routes->get('/users/create', 'Users::create');  // form tambah user
$routes->post('/users/store', 'Users::store');   // aksi simpan user

//tambahan 
$routes->get('/users', 'Users::index', $allRole); // menampilkan data user
$routes->get('/users/edit/(:num)', 'Users::edit/$1', $allRole); // form edit user
$routes->post('/users/update/(:num)', 'Users::update/$1', $allRole); // aksi update user
$routes->get('/users/delete/(:num)', 'Users::delete/$1', $allRole); // aksi hapus user

//tambahan 
$routes->get('/items/create', 'items::create', $allRole); // form tambah items
$routes->post('/items/store', 'items::store', $allRole); // aksi simpan items
$routes->get('/items', 'items::index', $allRole); // menampilkan data items
$routes->get('/items/edit/(:num)', 'items::edit', $allRole); // form edit items
$routes->post('/items/update/(:num)', 'items::update', $allRole); // aksi update items
$routes->get('/items/delete/(:num)', 'items::delete', $allRole); // aksi hapus item
