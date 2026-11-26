<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', function() {
    if (session()->get('isLoggedIn')) {
        return redirect()->to('/dashboard');
    }
    return redirect()->to('/login');
});

// Guest Routes
$routes->group('', ['filter' => 'guest'], function($routes) {
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::registerSubmit');
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::loginSubmit');
    $routes->get('forgot-password', 'AuthController::forgotPassword');
    $routes->post('forgot-password', 'AuthController::forgotPasswordSubmit');
});

// Authenticated Routes
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('logout', 'AuthController::logout');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->post('dashboard', 'DashboardController::index');

    // Submeters
    $routes->get('submeters/(:segment)', 'SubmeterController::index/$1');
    $routes->post('submeters/(:segment)', 'SubmeterController::store/$1');
    $routes->post('submeters/update/(:num)', 'SubmeterController::update/$1');
    $routes->post('submeters/delete/(:num)', 'SubmeterController::delete/$1');
    $routes->post('submeters/main-meter/update/(:num)', 'SubmeterController::updateMainMeter/$1');

    // Billing Cycles
    $routes->get('billing', 'BillingController::index');
    $routes->post('billing', 'BillingController::store');
    $routes->get('billing/previous-readings', 'BillingController::getPreviousReadings');
    $routes->get('billing/create/(:segment)', 'BillingController::create/$1');
    $routes->post('billing/store', 'BillingController::store');
    $routes->get('billing/(:num)', 'BillingController::show/$1');
    $routes->get('billing/invoice/(:num)', 'BillingController::printInvoice/$1');
    $routes->get('billing/summary/(:num)', 'BillingController::printSummary/$1');
    $routes->post('billing/toggle-paid/(:num)', 'BillingController::togglePaid/$1');
    $routes->post('billing/toggle-all-paid/(:num)', 'BillingController::toggleAllPaid/$1');
    $routes->post('billing/save-readings/(:num)', 'BillingController::saveReadings/$1');
    $routes->post('billing/delete/(:num)', 'BillingController::delete/$1');

    // Admin & Superadmin User Management
    $routes->get('admin/users', 'AdminController::index', ['filter' => 'admin']);
    $routes->post('admin/users/create', 'AdminController::createUser', ['filter' => 'admin']);
    $routes->post('admin/users/role/(:num)', 'AdminController::updateRole/$1', ['filter' => 'superadmin']);
    $routes->post('admin/users/delete/(:num)', 'AdminController::deleteUser/$1', ['filter' => 'admin']);
});
