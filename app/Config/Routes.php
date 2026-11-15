<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

service('auth')->routes($routes);

// After login: send staff to /admin and alumni to /alumni
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'session']);

// Alumni member portal
$routes->group('alumni', ['namespace' => 'App\Controllers\Alumni', 'filter' => ['session', 'group:alumni']], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
});

// Staff area (super admin, officer, registrar, dean)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['session', 'permission:admin.access']], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
});
