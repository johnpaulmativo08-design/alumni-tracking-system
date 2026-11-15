<?php
$user  = auth()->user();
$path  = '/' . trim(uri_string(), '/');
$links = [
    ['/alumni', 'Home', true],
    ['/alumni/profile', 'My profile', true],
    ['/alumni/career', 'Career', true],
    ['#', 'Surveys', false],
    ['#', 'Events', false],
    ['#', 'Jobs', false],
];
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Alumni']) ?>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center gap-6 px-4 py-3">
            <a href="<?= site_url('alumni') ?>" class="flex items-center gap-2 font-semibold text-brand-700">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-600 text-xs font-bold text-white">NB</span>
                <span class="hidden sm:inline">Northbridge Alumni</span>
            </a>
            <nav class="hidden flex-1 items-center gap-1 text-sm md:flex">
                <?php foreach ($links as [$href, $label, $ready]): ?>
                    <?php $active = $ready && ($href === $path || ($href !== '/alumni' && str_starts_with($path, $href))); ?>
                    <a href="<?= $ready ? site_url($href) : '#' ?>" <?= $ready ? '' : 'aria-disabled="true" title="Coming soon"' ?>
                       class="rounded-lg px-3 py-2 <?= $active ? 'bg-brand-50 font-medium text-brand-700' : ($ready ? 'hover:bg-slate-100' : 'cursor-not-allowed text-slate-400') ?>"><?= esc($label) ?></a>
                <?php endforeach ?>
            </nav>
            <div class="ml-auto flex items-center gap-3 text-sm">
                <span class="hidden text-slate-500 sm:inline"><?= esc($user->username ?? $user->email) ?></span>
                <a href="<?= site_url('account/password') ?>" class="hidden rounded-lg px-3 py-1.5 text-slate-600 hover:bg-slate-100 sm:inline">Password</a>
                <a href="<?= site_url('logout') ?>" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-100">Log out</a>
            </div>
        </div>
        <nav class="flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 text-sm md:hidden">
            <?php foreach ($links as [$href, $label, $ready]): ?>
                <a href="<?= $ready ? site_url($href) : '#' ?>" class="shrink-0 rounded-lg px-3 py-1.5 <?= ($ready && ($href === $path || ($href !== '/alumni' && str_starts_with($path, $href)))) ? 'bg-brand-50 font-medium text-brand-700' : ($ready ? '' : 'text-slate-400') ?>"><?= esc($label) ?></a>
            <?php endforeach ?>
        </nav>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-8">
        <?= view('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
