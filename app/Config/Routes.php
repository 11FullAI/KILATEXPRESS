<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('tracking', 'Tracking::index');


// ==============================
// AUTHENTICATION
// ==============================

$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::processLogin');

$routes->get('register', 'Auth::register');
$routes->post('register/process', 'Auth::processRegister');

$routes->post('logout', 'Auth::logout');

// ==============================
// CUSTOMER
// ==============================

$routes->get('dashboard', 'Dashboard::index', [
    'filter' => ['auth', 'role:customer']
]);

$routes->get('complaints', 'Complaint::index', [
    'filter' => ['auth', 'role:customer']
]);

$routes->get('complaints/create', 'Complaint::create', [
    'filter' => ['auth', 'role:customer']
]);

$routes->post('complaints/store', 'Complaint::store', [
    'filter' => ['auth', 'role:customer']
]);

$routes->get('complaints/detail/(:num)', 'Complaint::detail/$1', [
    'filter' => ['auth', 'role:customer']
]);

$routes->get('complaints/attachment/view/(:num)', 'Complaint::viewAttachment/$1', [
    'filter' => ['auth', 'role:customer']
]);
$routes->get('complaints/attachment/download/(:num)', 'Complaint::downloadAttachment/$1', [
    'filter' => ['auth', 'role:customer']
]);

$routes->post('complaints/message/(:num)', 'Complaint::sendMessage/$1', [
    'filter' => ['auth', 'role:customer']
]);

// ==============================
// ADMIN DASHBOARD
// ==============================

$routes->get('admin/dashboard', 'Admin::dashboard', [
    'filter' => ['auth', 'role:admin']
]);

// ==============================
// ADMIN COMPLAINTS
// ==============================

$routes->get('admin/complaints', 'Admin::complaints', [
    'filter' => ['auth', 'role:admin']
]);

$routes->get('admin/complaints/detail/(:num)', 'Admin::complaintDetail/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/complaints/reply/(:num)', 'Admin::replyComplaint/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/complaints/status/(:num)', 'Admin::updateComplaintStatus/$1', [
    'filter' => ['auth', 'role:admin']
]);

// ==============================
// ADMIN SHIPMENTS
// ==============================

$routes->get('admin/shipments', 'Shipment::index', [
    'filter' => ['auth', 'role:admin']
]);

$routes->get('admin/shipments/create', 'Shipment::create', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/shipments/store', 'Shipment::store', [
    'filter' => ['auth', 'role:admin']
]);

$routes->get('admin/shipments/edit/(:num)', 'Shipment::edit/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/shipments/update/(:num)', 'Shipment::update/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/shipments/cancel/(:num)', 'Shipment::cancel/$1', [
    'filter' => ['auth', 'role:admin']
]);

// ==============================
// ADMIN USERS
// ==============================

$routes->get('admin/users', 'Users::index', [
    'filter' => ['auth', 'role:admin']
]);

$routes->get('admin/users/detail/(:num)', 'Users::detail/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->get('admin/users/edit/(:num)', 'Users::edit/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/users/update/(:num)', 'Users::update/$1', [
    'filter' => ['auth', 'role:admin']
]);

$routes->post('admin/users/delete/(:num)', 'Users::delete/$1', [
    'filter' => ['auth', 'role:admin']
]);
