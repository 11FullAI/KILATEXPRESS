<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('tracking', 'Tracking::index');


$routes->get('DatabaseTest', 'DatabaseTest::index');
$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::processLogin');

$routes->get('register', 'Auth::register');
$routes->post('register/process', 'Auth::processRegister');

$routes->post('logout', 'Auth::logout');

$routes->get('dashboard', 'Dashboard::index', [
    'filter' => ['auth', 'role:customer']
]);

$routes->get('admin/dashboard', 'Admin::dashboard', [
    'filter' => ['auth', 'role:admin']
]);

$routes->get('admin/shipments', 'Shipment::index', [
    'filter' => ['auth', 'role:admin']
]);