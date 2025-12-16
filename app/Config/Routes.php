<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Frontend Routes
$routes->get('/', 'Home::index');
$routes->get('/aktivitas', 'Frontend\AktivitasController::index');
$routes->get('/biodata-cv', 'Frontend\BiodataCvController::index');
$routes->get('/biodata-cv/detail/(:num)', 'Frontend\BiodataCvController::detail/$1');
$routes->get('/biodata-cv/download-pdf/(:num)', 'Frontend\BiodataCvController::downloadPDF/$1');
$routes->get('/pendidikan', 'Frontend\PendidikanController::index');
$routes->get('/portfolio', 'Frontend\PortfolioController::index');
$routes->get('/portfolio/detail/(:num)', 'Frontend\PortfolioController::detail/$1');
$routes->get('/sertifikat', 'Frontend\SertifikatController::index');
$routes->get('/contact', 'Frontend\ContactController::index');
$routes->post('/contact/store', 'Frontend\ContactController::store');
$routes->get('/blog', 'Frontend\BlogController::index');
$routes->get('/blog/(:segment)', 'Frontend\BlogController::detail/$1');
$routes->get('/search', 'Frontend\SearchController::index');

// Upload Routes - Allow any characters in filename (must be last route)
$routes->get('/uploads/aktivitas/(:any)', 'UploadController::aktivitas/$1');
$routes->get('/uploads/portfolio/(:any)', 'UploadController::portfolio/$1');
$routes->get('/uploads/sertifikat/(:any)', 'UploadController::sertifikat/$1');
$routes->get('/uploads/blog/(:any)', 'UploadController::blog/$1');
$routes->get('/uploads/profile/(:any)', 'UploadController::profile/$1');

// Auth Routes
$routes->get('/auth/login', 'AuthController::login');
$routes->post('/auth/processLogin', 'AuthController::processLogin');
$routes->get('/auth/logout', 'AuthController::logout');

// Admin Routes - Protected dengan adminAuth filter
$routes->group('admin', ['filter' => 'adminAuth'], function($routes) {
    // Admin Routes - Aktivitas
    $routes->group('aktivitas', function($routes) {
        $routes->get('/', 'Admin\AktivitasAdminController::index');
        $routes->get('create', 'Admin\AktivitasAdminController::create');
        $routes->post('store', 'Admin\AktivitasAdminController::store');
        $routes->get('edit/(:num)', 'Admin\AktivitasAdminController::edit/$1');
        $routes->post('update/(:num)', 'Admin\AktivitasAdminController::update/$1');
        $routes->get('delete/(:num)', 'Admin\AktivitasAdminController::delete/$1');
    });

    // Admin Routes - Biodata CV
    $routes->group('biodata-cv', function($routes) {
        $routes->get('/', 'Admin\BiodataCvAdminController::index');
        $routes->get('create', 'Admin\BiodataCvAdminController::create');
        $routes->post('store', 'Admin\BiodataCvAdminController::store');
        $routes->get('edit/(:num)', 'Admin\BiodataCvAdminController::edit/$1');
        $routes->post('update/(:num)', 'Admin\BiodataCvAdminController::update/$1');
        $routes->get('delete/(:num)', 'Admin\BiodataCvAdminController::delete/$1');
    });

    // Admin Routes - Pendidikan
    $routes->group('pendidikan', function($routes) {
        $routes->get('/', 'Admin\PendidikanAdminController::index');
        $routes->get('create', 'Admin\PendidikanAdminController::create');
        $routes->post('store', 'Admin\PendidikanAdminController::store');
        $routes->get('edit/(:num)', 'Admin\PendidikanAdminController::edit/$1');
        $routes->post('update/(:num)', 'Admin\PendidikanAdminController::update/$1');
        $routes->get('delete/(:num)', 'Admin\PendidikanAdminController::delete/$1');
    });

    // Admin Routes - Dashboard
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Admin Routes - Portfolio
    $routes->group('portfolio', function($routes) {
        $routes->get('/', 'Admin\PortfolioAdminController::index');
        $routes->get('create', 'Admin\PortfolioAdminController::create');
        $routes->post('store', 'Admin\PortfolioAdminController::store');
        $routes->get('edit/(:num)', 'Admin\PortfolioAdminController::edit/$1');
        $routes->post('update/(:num)', 'Admin\PortfolioAdminController::update/$1');
        $routes->get('delete/(:num)', 'Admin\PortfolioAdminController::delete/$1');
    });

    // Admin Routes - Sertifikat
    $routes->group('sertifikat', function($routes) {
        $routes->get('/', 'Admin\SertifikatAdminController::index');
        $routes->get('create', 'Admin\SertifikatAdminController::create');
        $routes->post('store', 'Admin\SertifikatAdminController::store');
        $routes->get('edit/(:num)', 'Admin\SertifikatAdminController::edit/$1');
        $routes->post('update/(:num)', 'Admin\SertifikatAdminController::update/$1');
        $routes->get('delete/(:num)', 'Admin\SertifikatAdminController::delete/$1');
    });

    // Admin Routes - Contact
    $routes->group('contact', function($routes) {
        $routes->get('/', 'Admin\ContactAdminController::index');
        $routes->get('detail/(:num)', 'Admin\ContactAdminController::detail/$1');
        $routes->post('update-status/(:num)', 'Admin\ContactAdminController::updateStatus/$1');
        $routes->get('delete/(:num)', 'Admin\ContactAdminController::delete/$1');
    });

    // Admin Routes - Blog
    $routes->group('blog', function($routes) {
        $routes->get('/', 'Admin\BlogAdminController::index');
        $routes->get('create', 'Admin\BlogAdminController::create');
        $routes->post('store', 'Admin\BlogAdminController::store');
        $routes->get('edit/(:num)', 'Admin\BlogAdminController::edit/$1');
        $routes->post('update/(:num)', 'Admin\BlogAdminController::update/$1');
        $routes->get('delete/(:num)', 'Admin\BlogAdminController::delete/$1');
    });

    // Admin Routes - Settings
    $routes->get('settings', 'Admin\SettingsController::index');
    $routes->post('settings/update', 'Admin\SettingsController::update');

    // Admin Routes - Activity Log
    $routes->get('activity-log', 'Admin\ActivityLogController::index');

    // Admin Routes - Export
    $routes->get('export/aktivitas', 'Admin\ExportController::aktivitas');
    $routes->get('export/biodata-cv', 'Admin\ExportController::biodataCv');
    $routes->get('export/portfolio', 'Admin\ExportController::portfolio');
});
