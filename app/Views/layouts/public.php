<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Home']) ?>
</head>
<body class="min-h-screen font-sans">
    <header class="sticky top-0 z-30 border-b border-sand/70 bg-cream/85 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3" aria-label="Main">
            <a href="<?= site_url('/') ?>" class="flex items-center gap-2.5">
                <?= view('partials/logo', ['size' => 'h-9 w-9']) ?>
                <span class="leading-tight"><span class="block font-serif text-base font-semibold text-brand-900">Northbridge</span><span class="block text-[11px] tracking-wide text-gold-600">State University · Alumni</span></span>
            </a>
            <div class="flex items-center gap-2 text-sm">
                <?php if (auth()->loggedIn()): ?>
                    <a href="<?= site_url('dashboard') ?>" class="btn-primary"><?= icon('layout-dashboard') ?>My dashboard</a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn-ghost">Log in</a>
                    <a href="<?= site_url('register') ?>" class="btn-primary">Join the network</a>
                <?php endif ?>
            </div>
        </nav>
    </header>
    <main>
        <div class="mx-auto max-w-6xl px-4 pt-4"><?= view('partials/flash') ?></div>
        <?= $this->renderSection('content') ?>
    </main>
    <footer class="mt-16 bg-brand-900 text-brand-200">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-3">
            <div class="flex items-start gap-3">
                <?= view('partials/logo', ['size' => 'h-10 w-10']) ?>
                <p class="text-sm leading-relaxed"><span class="font-serif text-base font-semibold text-white">Northbridge State University</span><br>Office of Alumni Affairs<br>Mabalacat City, Pampanga</p>
            </div>
            <div class="text-sm">
                <p class="mb-2 font-semibold text-white">For alumni</p>
                <ul class="space-y-1"><li><a class="hover:text-gold-300" href="<?= site_url('register') ?>">Create an account</a></li><li><a class="hover:text-gold-300" href="<?= site_url('login') ?>">Log in</a></li><li><a class="hover:text-gold-300" href="<?= site_url('privacy') ?>">Data Privacy Notice</a></li></ul>
            </div>
            <p class="text-xs text-brand-300 sm:text-right">Demo project · fictional institution and data.<br>Built with CodeIgniter 4 and Tailwind CSS.</p>
        </div>
    </footer>
</body>
</html>
