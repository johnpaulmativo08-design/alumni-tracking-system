<?php
$user      = auth()->user();
$path      = '/' . trim(uri_string(), '/');
$role      = $user->getGroups()[0] ?? '';
$roleTitle = setting('AuthGroups.groups')[$role]['title'] ?? ucfirst($role);
$profile   = null;

// [href, label, icon, permission]
$nav = [
    'Overview' => [
        ['/admin', 'Dashboard', 'layout-dashboard', 'admin.access'],
        ['/admin/reports', 'Reports', 'chart-bar', 'reports.view'],
    ],
    'Alumni' => [
        ['/admin/alumni?status=pending', 'Verification queue', 'user-check', 'alumni.verify'],
        ['/admin/alumni', 'Alumni records', 'users', 'alumni.view'],
        ['/admin/graduates', 'Graduate list', 'school', 'graduates.manage'],
    ],
    'Engagement' => [
        ['/admin/surveys', 'Tracer surveys', 'clipboard-list', 'surveys.manage'],
        ['/admin/events', 'Events', 'calendar-event', 'events.manage'],
        ['/admin/announcements', 'Announcements', 'speakerphone', 'announcements.manage'],
        ['/admin/jobs', 'Job board', 'briefcase', 'jobs.moderate'],
    ],
    'System' => [
        ['/admin/staff', 'Staff accounts', 'id-badge-2', 'users.manage'],
        ['/admin/programs', 'Colleges and programs', 'building-community', 'settings.manage'],
        ['/admin/privacy-requests', 'Privacy requests', 'shield-lock', 'settings.manage'],
        ['/admin/audit', 'Audit log', 'history', 'audit.view'],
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
$pendingCount = $user->can('alumni.verify')
    ? \App\Libraries\Scope::apply(db_connect()->table('alumni_profiles ap')->join('programs p', 'p.id = ap.program_id')
        ->where('ap.verification_status', 'pending')->where('ap.deleted_at', null))->countAllResults()
    : 0;
$name = $user->username ?? strstr((string) $user->email, '@', true);
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Staff']) ?>
    <?= $this->renderSection('head') ?>
</head>
<body class="min-h-screen font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-3 focus:py-2">Skip to content</a>
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-brand-950/40 backdrop-blur-sm lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-68 -translate-x-full flex-col bg-brand-800 text-white transition-transform duration-200 lg:translate-x-0" style="width:17rem">
        <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-5 pt-5 pb-4">
            <?= view('partials/logo', ['size' => 'h-10 w-10']) ?>
            <span class="leading-tight">
                <span class="block font-serif text-lg font-semibold">Northbridge</span>
                <span class="block text-xs tracking-wide text-gold-300">Alumni Office</span>
            </span>
        </a>
        <div class="mx-5 mb-3 h-px bg-gradient-to-r from-gold-500/60 via-gold-500/20 to-transparent"></div>
        <nav class="flex-1 space-y-5 overflow-y-auto px-3 pb-6" aria-label="Staff">
            <?php foreach ($nav as $heading => $items): ?>
                <?php $items = array_filter($items, static fn ($i) => $user->can($i[3])); ?>
                <?php if ($items === []) continue; ?>
                <div>
                    <p class="px-3 pb-1.5 text-[11px] font-semibold tracking-[0.14em] text-brand-300 uppercase"><?= esc($heading) ?></p>
                    <?php foreach ($items as [$href, $label, $ic]): ?>
                        <?php $active = $isActive($href); ?>
                        <a href="<?= site_url(ltrim($href, '/')) ?>" class="nav-link <?= $active ? 'nav-link-active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                            <?= icon($ic, 'text-lg ' . ($active ? 'text-gold-300' : 'text-brand-300')) ?>
                            <span class="flex-1"><?= esc($label) ?></span>
                            <?php if ($label === 'Verification queue' && $pendingCount): ?><span class="rounded-full bg-gold-400 px-2 py-0.5 text-[11px] font-bold text-brand-900"><?= $pendingCount ?></span><?php endif ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </nav>
        <div class="border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-gold-400 text-sm font-bold text-brand-900"><?= esc(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
                <span class="min-w-0 flex-1 leading-tight">
                    <span class="block truncate text-sm font-medium"><?= esc($name) ?></span>
                    <span class="block truncate text-xs text-brand-200"><?= esc($roleTitle) ?></span>
                </span>
                <a href="<?= site_url('account/password') ?>" class="rounded-lg p-1.5 text-brand-200 hover:bg-white/10 hover:text-white" title="Change password"><?= icon('key', 'text-lg', 'Change password') ?></a>
                <a href="<?= site_url('logout') ?>" class="rounded-lg p-1.5 text-brand-200 hover:bg-white/10 hover:text-white" title="Log out"><?= icon('logout', 'text-lg', 'Log out') ?></a>
            </div>
        </div>
    </aside>

    <div style="padding-left:0" class="lg:!pl-[17rem]">
        <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-sand bg-cream/85 px-4 py-3 backdrop-blur sm:px-8">
            <button id="sidebar-toggle" type="button" class="rounded-xl p-2 text-brand-800 hover:bg-white lg:hidden" aria-label="Open menu" aria-controls="sidebar"><?= icon('menu-2', 'text-xl') ?></button>
            <div class="min-w-0">
                <?php if (! empty($breadcrumb)): ?><p class="truncate text-xs text-stone-500"><?= esc($breadcrumb) ?></p><?php endif ?>
                <h1 class="truncate font-serif text-xl font-semibold text-brand-900"><?= esc($title ?? 'Dashboard') ?></h1>
            </div>
            <div class="ml-auto flex items-center gap-2">
                <?= $this->renderSection('actions') ?>
            </div>
        </header>
        <main id="main" class="px-4 py-6 sm:px-8 sm:py-8">
            <?= view('partials/flash') ?>
            <?= page_guide_bar() ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
