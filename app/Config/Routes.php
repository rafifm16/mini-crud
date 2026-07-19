<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->post('feedback/kirim', 'Home::submitFeedback');

// Grup admin
$routes->group('admin', function ($routes) {
  $routes->get('dashboard', 'Admin\Dashboard::index');

  // Artikel
  $routes->get('artikel', 'Admin\Articles::index');
  $routes->get('artikel/tambah', 'Admin\Articles::create');
  $routes->post('artikel/simpan', 'Admin\Articles::store');
  $routes->get('artikel/edit/(:num)', 'Admin\Articles::edit/$1');
  $routes->post('artikel/update/(:num)', 'Admin\Articles::update/$1');
  $routes->post('artikel/hapus/(:num)', 'Admin\Articles::delete/$1');

  // Feedback
  $routes->get('feedback', 'Admin\Feedback::index');
  $routes->post('feedback/hapus/(:num)', 'Admin\Feedback::delete/$1');
});
