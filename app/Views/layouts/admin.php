<?php
$user = auth()->user();
$path = '/' . trim(uri_string(), '/');
$role = $user->getGroups()[0] ?? '';
$roleTitle = setting('AuthGroups.groups')[$role]['title'] ?? ucfirst($role);
// [href, label, permission, built yet?]
$nav = [
    'Overview' => [
        ['/admin', 'Dashboard', 'admin.access', true],
    ],
    'Alumni' => [
        ['#', 'Verification queue', 'alumni.verify', false],
        ['#', 'Alumni records', 'alumni.view', false],
        ['#', 'Graduate list', 'graduates.manage', false],
    ],
    'Engagement' => [
        ['#', 'Tracer surveys', 'surveys.manage', false],
        ['#', 'Events', 'events.manage', false],
        ['#', 'Announcements', 'announcements.manage', false],
        ['#', 'Job board', 'jobs.moderate', false],
    ],
    'Insights' => [
        ['#', 'Reports', 'reports.view', false],
    ],
    'System' => [
        ['#', 'Staff accounts', 'users.manage', false],
        ['#', 'Colleges & programs', 'settings.manage', false],
        ['#', 'Audit log', 'audit.view', false],
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Staff']) ?>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/30 lg:hidden"></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform lg:translate-x-0">
        <a href="<?= site_url('admin') ?>" class="flex items-center gap-2 px-5 py-4 font-semibold text-brand-700">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-600 text-xs font-bold text-white">NB</span>
            Alumni Office
        </a>
        <nav class="flex-1 space-y-5 overflow-y-auto px-3 pb-6 text-sm">
            <?php foreach ($nav as $heading => $items): ?>
                <?php $items = array_filter($items, static fn ($i) => $user->can($i[2])); ?>
                <?php if ($items === []) continue; ?>
                <div>
                    <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wide text-slate-400"><?= esc($heading) ?></p>
                    <?php foreach ($items as [$href, $label, , $ready]): ?>
                        <?php $active = $href === $path; ?>
                        <a href="<?= $ready ? site_url($href) : '#' ?>" <?= $ready ? '' : 'aria-disabled="true"' ?>
                           class="flex items-center justify-between rounded-lg px-3 py-2 <?= $active ? 'bg-brand-50 font-medium text-brand-700' : ($ready ? 'hover:bg-slate-100' : 'cursor-not-allowed text-slate-400') ?>">
                            <?= esc($label) ?>
                            <?php if (! $ready): ?><span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Soon</span><?php endif ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur sm:px-6">
            <button id="sidebar-toggle" type="button" class="rounded-lg p-2 hover:bg-slate-100 lg:hidden" aria-label="Open menu" aria-controls="sidebar">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-base font-semibold"><?= esc($title ?? 'Dashboard') ?></h1>
            <div class="ml-auto flex items-center gap-3 text-sm">
                <span class="hidden text-right leading-tight sm:block">
                    <span class="block font-medium"><?= esc($user->username ?? $user->email) ?></span>
                    <span class="block text-xs text-slate-500"><?= esc($roleTitle) ?></span>
                </span>
                <a href="<?= site_url('logout') ?>" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-100">Log out</a>
            </div>
        </header>
        <main class="px-4 py-6 sm:px-6">
            <?= view('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <script>
    (() => {
        const sb = document.getElementById('sidebar'), bd = document.getElementById('sidebar-backdrop');
        const toggle = (open) => { sb.classList.toggle('-translate-x-full', !open); bd.classList.toggle('hidden', !open); };
        document.getElementById('sidebar-toggle').addEventListener('click', () => toggle(true));
        bd.addEventListener('click', () => toggle(false));
    })();
    </script>
</body>
</html>
