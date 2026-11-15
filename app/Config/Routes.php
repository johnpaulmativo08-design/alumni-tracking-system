<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

service('auth')->routes($routes, ['except' => ['register']]);
$routes->get('register', 'Auth\RegisterController::registerView', ['as' => 'register']);
$routes->post('register', 'Auth\RegisterController::registerAction');
$routes->get('privacy', 'Home::privacy');

// Test mode only (development + app.easyAuth = true): one-click demo logins
$routes->post('dev/login/(:segment)', 'DevLogin::login/$1');

// Sign in with Google (only active when GOOGLE_CLIENT_ID is set in .env)
$routes->get('auth/google', 'Auth\GoogleController::redirect', ['filter' => 'auth-rates']);
$routes->get('auth/google/callback', 'Auth\GoogleController::callback', ['filter' => 'auth-rates']);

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

    $routes->get('surveys', 'Surveys::index');
    $routes->get('surveys/(:num)', 'Surveys::show/$1');
    $routes->post('surveys/(:num)', 'Surveys::submit/$1');

    $routes->get('events', 'Events::index');
    $routes->get('events/(:num)', 'Events::show/$1');
    $routes->post('events/(:num)/rsvp', 'Events::rsvp/$1');
    $routes->get('announcements/(:num)', 'Events::announcement/$1');

    $routes->get('jobs', 'Jobs::index');
    $routes->get('jobs/new', 'Jobs::form');
    $routes->post('jobs/new', 'Jobs::save');
    $routes->get('jobs/mine', 'Jobs::mine');
    $routes->get('jobs/(:num)', 'Jobs::show/$1');
    $routes->get('jobs/(:num)/edit', 'Jobs::form/$1');
    $routes->post('jobs/(:num)/edit', 'Jobs::save/$1');
    $routes->post('jobs/(:num)/close', 'Jobs::close/$1');

    $routes->get('directory', 'Directory::index');
    $routes->get('directory/(:num)', 'Directory::show/$1');

    $routes->get('privacy', 'Privacy::index');
    $routes->get('privacy/download', 'Privacy::download');
    $routes->post('privacy/request', 'Privacy::request');
});

// Photos (owner, staff, or other alumni when listed in the directory)
$routes->get('media/photo/(:num)', 'Media::photo/$1', ['filter' => 'session']);

// Staff area (super admin, officer, registrar, dean)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['session', 'permission:admin.access']], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    // Alumni records + verification queue
    $routes->get('alumni', 'Alumni::index', ['filter' => 'permission:alumni.view']);
    $routes->get('alumni/export', 'Alumni::export', ['filter' => 'permission:reports.export']);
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

    // Tracer surveys
    $routes->group('surveys', ['filter' => 'permission:surveys.manage'], static function ($routes) {
        $routes->get('/', 'Surveys::index');
        $routes->get('new', 'Surveys::form');
        $routes->post('new', 'Surveys::save');
        $routes->get('(:num)', 'Surveys::show/$1');
        $routes->get('(:num)/edit', 'Surveys::form/$1');
        $routes->post('(:num)/edit', 'Surveys::save/$1');
        $routes->post('(:num)/questions', 'Surveys::saveQuestion/$1');
        $routes->post('(:num)/questions/(:num)', 'Surveys::saveQuestion/$1/$2');
        $routes->post('(:num)/questions/(:num)/delete', 'Surveys::deleteQuestion/$1/$2');
        $routes->post('(:num)/questions/(:num)/move/(up|down)', 'Surveys::moveQuestion/$1/$2/$3');
        $routes->post('(:num)/template', 'Surveys::addTemplate/$1');
        $routes->post('(:num)/duplicate', 'Surveys::duplicate/$1');
        $routes->get('(:num)/results', 'Surveys::results/$1');
        $routes->get('(:num)/export', 'Surveys::export/$1');
    });

    // Events
    $routes->group('events', ['filter' => 'permission:events.manage'], static function ($routes) {
        $routes->get('/', 'Events::index');
        $routes->get('new', 'Events::form');
        $routes->post('new', 'Events::save');
        $routes->get('(:num)', 'Events::show/$1');
        $routes->get('(:num)/edit', 'Events::form/$1');
        $routes->post('(:num)/edit', 'Events::save/$1');
        $routes->get('(:num)/attendees.csv', 'Events::attendees/$1');
    });

    // Announcements
    $routes->group('announcements', ['filter' => 'permission:announcements.manage'], static function ($routes) {
        $routes->get('/', 'Announcements::index');
        $routes->get('new', 'Announcements::form');
        $routes->post('new', 'Announcements::save');
        $routes->get('(:num)/edit', 'Announcements::form/$1');
        $routes->post('(:num)/edit', 'Announcements::save/$1');
        $routes->post('(:num)/delete', 'Announcements::delete/$1');
    });

    // Job board moderation
    $routes->group('jobs', ['filter' => 'permission:jobs.moderate'], static function ($routes) {
        $routes->get('/', 'Jobs::index');
        $routes->get('(:num)', 'Jobs::show/$1');
        $routes->post('(:num)/(approve|reject|close)', 'Jobs::moderate/$1/$2');
    });

    // Reports
    $routes->group('reports', ['filter' => 'permission:reports.view'], static function ($routes) {
        $routes->get('/', 'Reports::index');
        $routes->get('ched', 'Reports::ched');
        $routes->get('employment', 'Reports::employment');
        $routes->get('(ched|employment)/export/(xlsx|pdf)', 'Reports::export/$1/$2', ['filter' => 'permission:reports.export']);
    });

    // System
    $routes->group('staff', ['filter' => 'permission:users.manage'], static function ($routes) {
        $routes->get('/', 'Staff::index');
        $routes->post('/', 'Staff::create');
        $routes->post('(:num)/role', 'Staff::role/$1');
        $routes->post('(:num)/toggle', 'Staff::toggle/$1');
    });
    $routes->group('programs', ['filter' => 'permission:settings.manage'], static function ($routes) {
        $routes->get('/', 'Programs::index');
        $routes->post('colleges', 'Programs::saveCollege');
        $routes->post('colleges/(:num)', 'Programs::saveCollege/$1');
        $routes->post('/', 'Programs::saveProgram');
        $routes->post('(:num)', 'Programs::saveProgram/$1');
    });
    $routes->group('privacy-requests', ['filter' => 'permission:settings.manage'], static function ($routes) {
        $routes->get('/', 'PrivacyRequests::index');
        $routes->post('(:num)/(complete|decline)', 'PrivacyRequests::resolve/$1/$2');
    });
    $routes->get('audit', 'Audit::index', ['filter' => 'permission:audit.view']);
});
