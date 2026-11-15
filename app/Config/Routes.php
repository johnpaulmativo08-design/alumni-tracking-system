<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

service('auth')->routes($routes, ['except' => ['register']]);
$routes->get('register', 'Auth\RegisterController::registerView', ['as' => 'register']);
$routes->post('register', 'Auth\RegisterController::registerAction');
$routes->get('privacy', 'Home::privacy');

// Staff-created accounts: set password from the emailed invite link
$routes->get('invite/(:segment)', 'Auth\InviteController::show/$1');
$routes->post('invite/(:segment)', 'Auth\InviteController::accept/$1', ['filter' => 'auth-rates']);

// Any signed-in user
$routes->get('account/password', 'Account::password', ['filter' => 'session']);
$routes->post('account/password', 'Account::updatePassword', ['filter' => 'session']);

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

    // Alumni records + verification queue
    $routes->get('alumni', 'Alumni::index', ['filter' => 'permission:alumni.view']);
    $routes->get('alumni/(:num)', 'Alumni::show/$1', ['filter' => 'permission:alumni.view']);
    $routes->post('alumni/(:num)/approve', 'Alumni::approve/$1', ['filter' => 'permission:alumni.verify']);
    $routes->post('alumni/(:num)/reject', 'Alumni::reject/$1', ['filter' => 'permission:alumni.verify']);
    $routes->post('alumni/bulk-approve', 'Alumni::bulkApprove', ['filter' => 'permission:alumni.verify']);

    // Registrar's graduate list
    $routes->group('graduates', ['filter' => 'permission:graduates.manage'], static function ($routes) {
        $routes->get('/', 'Graduates::index');
        $routes->get('import', 'Graduates::importForm');
        $routes->post('import', 'Graduates::importPreview');
        $routes->post('import/confirm', 'Graduates::importConfirm');
        $routes->get('template', 'Graduates::template');
        $routes->post('invite', 'Graduates::invite', ['filter' => 'permission:alumni.edit']);
    });
});
