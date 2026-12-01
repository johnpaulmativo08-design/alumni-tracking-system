<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

/**
 * Roles (Shield "groups") and what each may do.
 *
 * - admin:      Alumni Office staff — everything: verification, graduate list, surveys, events, content,
 *               reports, staff accounts and settings
 * - registrar:  keeps the official graduate list and helps verify sign-ups
 * - dean:       read-only reports and alumni list for their own college (see dean_assignments)
 * - alumni:     the member portal (no admin permissions)
 *
 * Staff area access is the `admin.access` permission. Dean scoping to one college is enforced in
 * queries, not here: deans have `reports.view` but not `reports.view-all`.
 */
class AuthGroups extends ShieldAuthGroups
{
    public string $defaultGroup = 'alumni';

    public array $groups = [
        'admin'      => ['title' => 'Admin', 'description' => 'Alumni Office staff: full control of the system.'],
        'registrar'  => ['title' => 'Registrar', 'description' => 'Maintains the official graduate list and verifies sign-ups.'],
        'dean'       => ['title' => 'Dean / Program Head', 'description' => 'Read-only reports for their own college.'],
        'alumni'     => ['title' => 'Alumni', 'description' => 'Graduates using the member portal.'],
    ];

    public array $permissions = [
        'admin.access'         => 'Can open the staff area',
        'users.manage'         => 'Can create staff accounts and assign roles',
        'settings.manage'      => 'Can change system settings, campuses and programs',
        'audit.view'           => 'Can view the audit log',
        'alumni.view'          => 'Can view alumni records',
        'alumni.verify'        => 'Can approve or reject alumni sign-ups',
        'alumni.edit'          => 'Can edit alumni records and create alumni accounts',
        'graduates.manage'     => 'Can import and edit the official graduate list',
        'surveys.manage'       => 'Can build and run tracer surveys',
        'events.manage'        => 'Can manage events',
        'announcements.manage' => 'Can manage announcements',
        'jobs.moderate'        => 'Can approve or reject job posts',
        'jobs.post'            => 'Can post job openings from the staff area',
        'reports.view'         => 'Can view reports (own college only unless view-all)',
        'reports.view-all'     => 'Can view reports for every college',
        'reports.export'       => 'Can export reports',
        'content.manage'       => 'Can publish alumni stories and featured content',
        'community.moderate'   => 'Can hide or restore community posts',
        'documents.manage'     => 'Can process alumni document requests',
        'inbox.manage'         => 'Can read and answer messages from the public contact form',
        'notifications.send'   => 'Can broadcast notifications to alumni',
    ];

    public array $matrix = [
        'admin'      => ['admin.*', 'users.*', 'settings.*', 'audit.*', 'alumni.*', 'graduates.*', 'surveys.*', 'events.*', 'announcements.*', 'jobs.*', 'reports.*',
            'content.*', 'community.*', 'documents.*', 'inbox.*', 'notifications.*'],
        'registrar'  => ['admin.access', 'alumni.view', 'alumni.verify', 'alumni.edit', 'graduates.manage', 'reports.view', 'reports.view-all', 'reports.export', 'documents.manage', 'jobs.post'],
        'dean'       => ['admin.access', 'alumni.view', 'reports.view', 'reports.export', 'jobs.post'],
        'alumni'     => [],
    ];
}
