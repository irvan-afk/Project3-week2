<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// mulai dari sini

// tes tampil ke layar
$routes->get('/Mahasiswa', 'Mahasiswa::index');
$routes->get('/Mahasiswa/profil', 'Mahasiswa::profil');
$routes->get('/cekdb', 'Mahasiswa::cek_db');  // tes koneksi ke database

// tampil hello world
$routes->get('/hello', 'HelloWorld::printHellWorld');
$routes->get('/helloreturn', 'HelloWorld::returnHelloWorld');

//table loop
$routes->get('/Table', 'Table::PrintTable');
$routes->get('/TableLoop', 'TableLoop::PrintTableLoop');

// tampil data
$routes->get('/TampilData', 'GetDatabase::index');
$routes->get('/DataMahasiswa/detail/(:num)', 'GetDatabase::detail/$1');


// crud
$routes->get('/Database', 'GetDatabase::crud');

// create
$routes->get('/DataMahasiswa/FormCreate', function() {return view('FormAdd');});
$routes->post('/DataMahasiswa/create', 'GetDatabase::create'); // simpan data

// update
$routes->get('/DataMahasiswa/edit/(:num)', 'GetDatabase::edit/$1');
$routes->post('/DataMahasiswa/update/(:num)', 'GetDatabase::update/$1');

// delete
$routes->get('/DataMahasiswa/delete/(:num)', 'GetDatabase::delete/$1');

// Search
$routes->get('/DataMahasiswa/search', 'GetDatabase::search');
