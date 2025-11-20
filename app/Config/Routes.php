<?php

use CodeIgniter\Router\RouteCollection;

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Cv'); // Kita ubah default controller ke Cv
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// $routes->setAutoRoute(true); // Pastikan ini dimatikan (false) atau dikomentari agar lebih aman

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// 1. Halaman Utama (Home / Profil)
$routes->get('/', 'Cv::index');

// 2. Halaman Pendidikan
$routes->get('/education', 'Cv::education');

// 3. Halaman Pengalaman
$routes->get('/experience', 'Cv::experience');

// 4. Halaman Keahlian (Skills)
$routes->get('/skills', 'Cv::skills');

// 5. Halaman Portofolio
$routes->get('/portfolio', 'Cv::portfolio');

/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}