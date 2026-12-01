<?php
$path  = '/' . trim(uri_string(), '/');
$links = [
    ['/', 'Home'], ['/about', 'About'], ['/stories', 'Alumni stories'], ['/news', 'News'],
    ['/events', 'Events'], ['/careers', 'Careers'], ['/alumni-directory', 'Directory'], ['/contact', 'Contact'],
];
$on = static fn (string $href) => $href === '/' ? $path === '/' : str_starts_with($path, $href);
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Home']) ?>
    <?= $this->renderSection('head') ?>
</head>
<body class="min-h-screen font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-3 focus:py-2">Skip to content</a>

    <!-- Utility bar -->
    <div class="bg-brand-950 text-[12px] text-brand-200">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-2">
            <span class="hidden items-center gap-1.5 sm:flex"><?= icon('map-pin') ?>Office of Alumni Affairs · Mabalacat City, Pampanga</span>
            <span class="ml-auto flex items-center gap-4">
                <a href="<?= site_url('contact') ?>" class="hover:text-white">Contact</a>
                <?php if (auth()->loggedIn()): ?>
                    <a href="<?= site_url('dashboard') ?>" class="font-semibold text-gold-300 hover:text-gold-200"><?= icon('layout-dashboard') ?> My portal</a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="hover:text-white">Alumni log in</a>
                    <a href="<?= site_url('login') ?>" class="hover:text-white">Staff log in</a>
                <?php endif ?>
            </span>
        </div>
    </div>

    <!-- Main header -->
    <header class="sticky top-0 z-30 border-b-[1.5px] border-sand/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center gap-6 px-4 py-3">
            <a href="<?= site_url('/') ?>" class="flex items-center gap-3">
                <?= view('partials/logo', ['size' => 'h-12 w-11']) ?>
                <span class="leading-tight">
                    <span class="block font-serif text-lg font-semibold text-brand-900">Northbridge State University</span>
                    <span class="block text-[11px] font-semibold tracking-[0.18em] text-gold-600 uppercase">Alumni Association</span>
                </span>
            </a>
            <nav class="ml-auto hidden items-center gap-1 lg:flex" aria-label="Main">
                <?php foreach ($links as [$href, $label]): ?>
                    <a href="<?= site_url(ltrim($href, '/')) ?>" <?= $on($href) ? 'aria-current="page"' : '' ?>
                       class="relative px-3 py-2 text-[14px] font-medium whitespace-nowrap transition-colors <?= $on($href) ? 'text-brand-900' : 'text-[#4d5869] hover:text-brand-900' ?>">
                        <?= esc($label) ?>
                        <span class="absolute inset-x-3 -bottom-[13px] h-[3px] rounded-t bg-gold-400 transition-transform duration-300 <?= $on($href) ? 'scale-x-100' : 'scale-x-0' ?>"></span>
                    </a>
                <?php endforeach ?>
            </nav>
            <?php if (! auth()->loggedIn()): ?>
                <a href="<?= site_url('register') ?>" class="btn-primary hidden lg:inline-flex">Join the network</a>
            <?php endif ?>
            <details data-menu class="relative ml-auto lg:hidden">
                <summary class="btn-secondary cursor-pointer list-none" aria-label="Menu"><?= icon('menu-2', 'text-lg') ?>Menu</summary>
                <div class="absolute right-0 z-40 mt-2 w-64 rounded-xl border-[1.5px] border-sand bg-white p-2 shadow-[var(--shadow-pop)]">
                    <?php foreach ($links as [$href, $label]): ?>
                        <a href="<?= site_url(ltrim($href, '/')) ?>" class="block rounded-lg px-3 py-2 text-sm <?= $on($href) ? 'bg-brand-50 font-semibold text-brand-900' : 'hover:bg-cream' ?>"><?= esc($label) ?></a>
                    <?php endforeach ?>
                    <a href="<?= site_url(auth()->loggedIn() ? 'dashboard' : 'register') ?>" class="btn-primary mt-2 w-full"><?= auth()->loggedIn() ? 'My portal' : 'Join the network' ?></a>
                </div>
            </details>
        </div>
    </header>

    <?php $back = auth()->loggedIn() ? session('return_to') : null; ?>
    <?php if ($back && str_starts_with((string) $back['url'], base_url())): ?>
        <a href="<?= esc($back['url'], 'attr') ?>" class="enter fixed bottom-5 left-5 z-40 inline-flex max-w-[calc(100vw-2.5rem)] items-center gap-2 rounded-full bg-brand-800 py-2.5 pr-5 pl-3 text-sm font-semibold text-white shadow-[var(--shadow-pop)] ring-2 ring-gold-400/70 transition hover:-translate-y-0.5 hover:bg-brand-700 motion-reduce:hover:translate-y-0">
            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-gold-500 text-brand-900"><?= icon('arrow-back-up') ?></span>
            <span class="truncate">Back to <?= esc($back['label']) ?></span>
        </a>
    <?php endif ?>
    <main id="main">
        <?php if (session('message') || session('error') || session('errors')): ?><div class="mx-auto max-w-7xl px-4 pt-5"><?= view('partials/flash') ?></div><?php endif ?>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="pattern-navy mt-20 text-brand-200">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div>
                <div class="flex items-center gap-3">
                    <?= view('partials/logo', ['size' => 'h-14 w-12']) ?>
                    <p class="leading-tight"><span class="block font-serif text-xl font-semibold text-white">Northbridge State University</span><span class="text-[11px] tracking-[0.18em] text-gold-300 uppercase">Alumni Association · Est. 1952</span></p>
                </div>
                <p class="mt-5 max-w-sm text-sm leading-relaxed">Office of Alumni Affairs, Administration Building, 2nd floor. McArthur Highway, Dau, Mabalacat City, Pampanga 2010.</p>
                <p class="mt-3 text-sm"><?= icon('mail') ?> alumni@northbridge.test · <?= icon('phone') ?> (045) 000 1952</p>
            </div>
            <div class="text-sm">
                <p class="mb-3 font-semibold tracking-wide text-white">Alumni</p>
                <ul class="space-y-2"><li><a class="hover:text-gold-300" href="<?= site_url('register') ?>">Join the network</a></li><li><a class="hover:text-gold-300" href="<?= site_url('login') ?>">Alumni portal</a></li><li><a class="hover:text-gold-300" href="<?= site_url('alumni-directory') ?>">Alumni directory</a></li><li><a class="hover:text-gold-300" href="<?= site_url('careers') ?>">Career opportunities</a></li></ul>
            </div>
            <div class="text-sm">
                <p class="mb-3 font-semibold tracking-wide text-white">Discover</p>
                <ul class="space-y-2"><li><a class="hover:text-gold-300" href="<?= site_url('about') ?>">About the association</a></li><li><a class="hover:text-gold-300" href="<?= site_url('stories') ?>">Alumni stories</a></li><li><a class="hover:text-gold-300" href="<?= site_url('news') ?>">News and announcements</a></li><li><a class="hover:text-gold-300" href="<?= site_url('events') ?>">Events and reunions</a></li></ul>
            </div>
            <div class="text-sm">
                <p class="mb-3 font-semibold tracking-wide text-white">Help</p>
                <ul class="space-y-2"><li><a class="hover:text-gold-300" href="<?= site_url('contact') ?>">Contact and support</a></li><li><a class="hover:text-gold-300" href="<?= site_url('privacy') ?>">Data Privacy Notice</a></li><li><a class="hover:text-gold-300" href="<?= site_url('login') ?>">Staff log in</a></li></ul>
            </div>
        </div>
        <div class="border-t-[1.5px] border-white/20">
            <p class="mx-auto max-w-7xl px-4 py-5 text-xs text-brand-300">© <?= date('Y') ?> Northbridge State University Alumni Association. Demo project — fictional institution and data; illustrations are placeholders for official photography.</p>
        </div>
    </footer>
</body>
</html>
