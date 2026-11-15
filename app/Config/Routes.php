<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

service('auth')->routes($routes, ['except' => ['register']]);
$routes->get('register', 'Auth\RegisterController::registerView', ['as' => 'register']);
$routes->post('register', 'Auth\RegisterController::registerAction');
$routes->get('privacy', 'Home::privacy');

// After login: send staff to /admin and alumni to /alumni
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'session']);

// Alumni member portal
$routes->group('alumni', ['namespace' => 'App\Controllers\Alumni', 'filter' => ['session', 'group:alumni']], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('profile', 'Profile::edit');
    $routes->post('profile', 'Profile::update');

    $routes->get('career', 'Career::index');
    $routes->get('career/(jobs|education|eligibility)/new', 'Career::form/$1');
    $routes->post('career/(jobs|education|eligibility)', 'Career::save/$1');
    $routes->get('career/(jobs|education|eligibility)/(:num)/edit', 'Career::form/$1/$2');
    $routes->post('career/(jobs|education|eligibility)/(:num)', 'Career::save/$1/$2');
    $routes->post('career/(jobs|education|eligibility)/(:num)/delete', 'Career::delete/$1/$2');
});

// Photos (owner, staff, or other alumni when listed in the directory)
$routes->get('media/photo/(:num)', 'Media::photo/$1', ['filter' => 'session']);

// Staff area (super admin, officer, registrar, dean)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['session', 'permission:admin.access']], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
});
