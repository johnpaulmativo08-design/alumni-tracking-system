<?php
$user      = auth()->user();
$path      = '/' . trim(uri_string(), '/');
// Remember this page so the public site can offer "Back to …" (see layouts/public.php)
if (strtolower(service('request')->getMethod()) === 'get') {
    session()->set('return_to', ['url' => current_url(true)->__toString(), 'label' => 'Staff console' . (isset($title) ? ' · ' . $title : '')]);
}
$role      = $user->getGroups()[0] ?? '';
$roleTitle = setting('AuthGroups.groups')[$role]['title'] ?? ucfirst($role);
$db        = db_connect();
$count     = static fn ($b) => $b->countAllResults();

$pendingCount = $user->can('alumni.verify')
    ? \App\Libraries\Scope::apply($db->table('alumni_profiles ap')->join('programs p', 'p.id = ap.program_id')->where('ap.verification_status', 'pending')->where('ap.deleted_at', null))->countAllResults() : 0;
$docCount     = $user->can('documents.manage') ? $db->table('document_requests')->whereIn('status', ['pending', 'processing'])->countAllResults() : 0;
$inboxCount   = $user->can('inbox.manage') ? $db->table('contact_messages')->where('status', 'new')->countAllResults() : 0;
$reportCount  = $user->can('community.moderate') ? $db->table('community_posts')->where('status', 'visible')->where('report_count >', 0)->countAllResults() : 0;
$jobCount     = $user->can('jobs.moderate') ? $db->table('job_posts')->where('status', 'pending')->countAllResults() : 0;

// [href, label, icon, permission, badge]
$nav = [
    'Overview' => [
        ['/admin', 'Dashboard', 'layout-dashboard', 'admin.access', 0],
        ['/admin/reports', 'Reports and analytics', 'chart-bar', 'reports.view', 0],
    ],
    'Alumni records' => [
        ['/admin/alumni?status=pending', 'Registration queue', 'user-check', 'alumni.verify', $pendingCount],
        ['/admin/alumni', 'Alumni records', 'users', 'alumni.view', 0],
        ['/admin/graduates', 'Graduate list', 'school', 'graduates.manage', 0],
        ['/admin/documents', 'Document requests', 'file-certificate', 'documents.manage', $docCount],
    ],
    'Engagement' => [
        ['/admin/surveys', 'Tracer surveys', 'clipboard-list', 'surveys.manage', 0],
        ['/admin/events', 'Events', 'calendar-event', 'events.manage', 0],
        ['/admin/jobs', 'Job board', 'briefcase', 'jobs.moderate', $jobCount],
        ['/admin/job-posts', 'My job posts', 'briefcase-2', 'jobs.post', 0],
        ['/admin/community', 'Community', 'messages', 'community.moderate', $reportCount],
    ],
    'Content and outreach' => [
        ['/admin/stories', 'Alumni stories', 'award', 'content.manage', 0],
        ['/admin/announcements', 'News and announcements', 'speakerphone', 'announcements.manage', 0],
        ['/admin/notifications', 'Broadcast notifications', 'bell-ringing', 'notifications.send', 0],
        ['/admin/inbox', 'Contact inbox', 'inbox', 'inbox.manage', $inboxCount],
    ],
    'Administration' => [
        ['/admin/staff', 'Staff and roles', 'id-badge-2', 'users.manage', 0],
        ['/admin/programs', 'Colleges and programs', 'building-community', 'settings.manage', 0],
        ['/admin/privacy-requests', 'Privacy requests', 'shield-lock', 'settings.manage', 0],
        ['/admin/audit', 'Audit log', 'history', 'audit.view', 0],
    ],
];
$isQueue  = str_starts_with($path, '/admin/alumni') && service('request')->getGet('status') === 'pending';
$isActive = static function (string $href) use ($path, $isQueue): bool {
    if ($href === '/admin/alumni?status=pending') {
        return $isQueue;
    }
    if ($href === '/admin') {
        return $path === '/admin';
    }

    return str_starts_with($path, $href) && ! ($href === '/admin/alumni' && $isQueue);
};
$crumbs = ['Alumni Relations Office'];
foreach ($nav as $section => $items) {
    foreach ($items as [$href, $label]) {
        if ($href !== '/admin' && $isActive($href)) {
            $crumbs = ['Alumni Relations Office', $section, $label];
        }
    }
}
$guide = page_guide();
$name  = $user->username ?? strstr((string) $user->email, '@', true);
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Alumni Relations Office']) ?>
    <?= $this->renderSection('head') ?>
</head>
<body class="min-h-screen font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-3 focus:py-2">Skip to content</a>
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-brand-950/50 backdrop-blur-sm lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[17rem] -translate-x-full flex-col bg-brand-900 text-white shadow-2xl transition-transform duration-300 lg:translate-x-0 lg:shadow-none" style="transition-timing-function: var(--ease-fluid)">
        <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-5 pt-5 pb-4">
            <?= view('partials/logo', ['size' => 'h-12 w-10']) ?>
            <span class="leading-tight">
                <span class="block font-serif text-[1.05rem] font-semibold">Alumni Relations Office</span>
                <span class="block text-[10px] font-semibold tracking-[0.18em] text-gold-300 uppercase">Northbridge State University</span>
            </span>
        </a>
        <div class="mx-5 mb-3 h-px bg-gradient-to-r from-gold-400/70 via-gold-400/20 to-transparent"></div>
        <nav class="flex-1 space-y-5 overflow-y-auto px-4 pb-6" aria-label="Staff">
            <?php foreach ($nav as $heading => $items): ?>
                <?php $items = array_filter($items, static fn ($i) => $user->can($i[3])); ?>
                <?php if ($items === []) continue; ?>
                <div>
                    <p class="px-3 pb-1.5 text-[10.5px] font-semibold tracking-[0.18em] text-brand-300 uppercase"><?= esc($heading) ?></p>
                    <?php foreach ($items as [$href, $label, $ic, , $badge]): ?>
                        <?php $on = $isActive($href); ?>
                        <a href="<?= site_url(ltrim($href, '/')) ?>" class="nav-link <?= $on ? 'nav-link-active' : '' ?>" <?= $on ? 'aria-current="page"' : '' ?>>
                            <?= icon($ic, 'text-[19px] ' . ($on ? 'text-gold-300' : 'text-brand-300')) ?>
                            <span class="flex-1"><?= esc($label) ?></span>
                            <?php if ($badge): ?><span class="rounded-full bg-gold-400 px-2 py-0.5 text-[11px] font-bold text-brand-900"><?= $badge > 99 ? '99+' : $badge ?></span><?php endif ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </nav>
        <div class="border-t-[1.5px] border-white/20 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-gold-400 text-sm font-bold text-brand-900"><?= esc(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
                <span class="min-w-0 flex-1 leading-tight"><span class="block truncate text-sm font-medium"><?= esc($name) ?></span><span class="block truncate text-xs text-brand-300"><?= esc($roleTitle) ?></span></span>
                <a href="<?= site_url('account/password') ?>" class="rounded-lg p-1.5 text-brand-300 hover:bg-white/10 hover:text-white" title="Change password"><?= icon('key', 'text-lg', 'Change password') ?></a>
                <a href="<?= site_url('logout') ?>" class="rounded-lg p-1.5 text-brand-300 hover:bg-white/10 hover:text-white" title="Log out"><?= icon('logout', 'text-lg', 'Log out') ?></a>
            </div>
        </div>
    </aside>

    <div class="lg:pl-[17rem]">
        <header class="sticky top-0 z-20 border-b-[1.5px] border-sand bg-cream/90 backdrop-blur">
            <div class="flex items-center gap-3 px-4 py-3 sm:px-8">
                <button id="sidebar-toggle" type="button" class="btn-secondary !px-2.5 lg:hidden" aria-label="Open menu" aria-controls="sidebar"><?= icon('menu-2', 'text-lg') ?></button>
                <?php if ($user->can('alumni.view')): ?>
                    <form action="<?= site_url('admin/alumni') ?>" method="get" class="relative max-w-md flex-1" role="search">
                        <?= icon('search', 'pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#6b7585]') ?>
                        <input type="search" name="q" placeholder="Find an alumnus by name, student no. or email" aria-label="Search alumni records" class="input !rounded-full !bg-white !pl-10">
                    </form>
                <?php endif ?>
                <a href="<?= site_url('/') ?>" class="btn-ghost ml-auto hidden sm:inline-flex"><?= icon('world') ?>View website</a>
            </div>
        </header>

        <?php if (empty($hideMasthead)): ?>
            <div class="border-b-[1.5px] border-sand bg-white px-4 pt-5 pb-5 sm:px-8">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-[12.5px] text-[#6b7585]">
                    <?php foreach ($crumbs as $i => $c): ?>
                        <?php if ($i > 0): ?><?= icon('chevron-right', 'text-[12px]') ?><?php endif ?>
                        <?php if ($i === 0): ?><a href="<?= site_url('admin') ?>" class="hover:text-brand-800"><?= esc($c) ?></a><?php else: ?><span><?= esc($c) ?></span><?php endif ?>
                    <?php endforeach ?>
                </nav>
                <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
                    <div class="min-w-0">
                        <h1 class="page-title"><?= esc($title ?? 'Dashboard') ?></h1>
                        <?php if ($guide): ?><p class="mt-1.5 max-w-3xl text-sm text-[#4d5869]"><?= esc($guide[1]) ?></p><?php endif ?>
                    </div>
                    <div class="flex flex-wrap items-center gap-2"><?= $this->renderSection('actions') ?></div>
                </div>
            </div>
        <?php endif ?>

        <main id="main" class="px-4 py-6 sm:px-8 sm:py-8">
            <?= view('partials/flash') ?>
            <div class="enter"><?= $this->renderSection('content') ?></div>
        </main>
    </div>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
