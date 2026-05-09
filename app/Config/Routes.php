<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth Routes
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');

// Protected Routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('/dashboard', 'DashboardController::index');

    // Users
    $routes->get('/users', 'UserController::index');
    $routes->get('/users/create', 'UserController::create');
    $routes->post('/users/store', 'UserController::store');
    $routes->get('/users/edit/(:num)', 'UserController::edit/$1');
    $routes->post('/users/update/(:num)', 'UserController::update/$1');
    $routes->get('/users/delete/(:num)', 'UserController::delete/$1');

    // Routes (Rute)
    $routes->get('/routes', 'RouteController::index');
    $routes->get('/routes/create', 'RouteController::create');
    $routes->post('/routes/store', 'RouteController::store');
    $routes->get('/routes/edit/(:num)', 'RouteController::edit/$1');
    $routes->post('/routes/update/(:num)', 'RouteController::update/$1');
    $routes->get('/routes/delete/(:num)', 'RouteController::delete/$1');

    // Schedules
    $routes->get('/schedules', 'ScheduleController::index');
    $routes->get('/schedules/create', 'ScheduleController::create');
    $routes->post('/schedules/store', 'ScheduleController::store');
    $routes->get('/schedules/edit/(:num)', 'ScheduleController::edit/$1');
    $routes->post('/schedules/update/(:num)', 'ScheduleController::update/$1');
    $routes->get('/schedules/delete/(:num)', 'ScheduleController::delete/$1');

    // Passengers
    $routes->get('/passengers', 'PassengerController::index');
    $routes->get('/passengers/create', 'PassengerController::create');
    $routes->post('/passengers/store', 'PassengerController::store');
    $routes->get('/passengers/edit/(:num)', 'PassengerController::edit/$1');
    $routes->post('/passengers/update/(:num)', 'PassengerController::update/$1');
    $routes->get('/passengers/delete/(:num)', 'PassengerController::delete/$1');

    // Bookings
    $routes->get('/bookings', 'BookingController::index');
    $routes->get('/bookings/create', 'BookingController::create');
    $routes->post('/bookings/store', 'BookingController::store');
    $routes->get('/bookings/edit/(:num)', 'BookingController::edit/$1');
    $routes->post('/bookings/update/(:num)', 'BookingController::update/$1');
    $routes->get('/bookings/delete/(:num)', 'BookingController::delete/$1');

    // Payments
    $routes->get('/payments', 'PaymentController::index');
    $routes->get('/payments/create', 'PaymentController::create');
    $routes->post('/payments/store', 'PaymentController::store');
    $routes->get('/payments/edit/(:num)', 'PaymentController::edit/$1');
    $routes->post('/payments/update/(:num)', 'PaymentController::update/$1');
    $routes->get('/payments/delete/(:num)', 'PaymentController::delete/$1');
});
