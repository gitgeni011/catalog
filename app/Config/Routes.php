<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =================================================================
// RUTE PUBLIK & AUTENTIKASI
// =================================================================

$routes->get('/', 'Home::index');

// Explicit route for the catalog page so landing buttons can link to '/catalog'
$routes->get('catalog', 'Catalog::index');

// Admin product management
$routes->get('admin/products', 'Admin::products');
$routes->get('admin/product/create', 'Admin::productCreate');
$routes->post('admin/product/store', 'Admin::productStore');
$routes->get('admin/product/edit/(:num)', 'Admin::productEdit/$1');
$routes->post('admin/product/update/(:num)', 'Admin::productUpdate/$1');
$routes->get('admin/product/delete/(:num)', 'Admin::productDelete/$1');

// Admin settings (site logo, banner, WA number etc)
$routes->get('admin/settings', 'Admin::settings');
$routes->post('admin/settings/save', 'Admin::settingsSave');


// =================================================================
// RUTE TERPROTEKSI (WAJIB LOGIN)
// =================================================================
