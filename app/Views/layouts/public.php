<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Alumni Tracking System') ?> · Northbridge State University</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="<?= site_url('/') ?>" class="font-semibold text-brand-700">Northbridge Alumni</a>
            <div class="flex items-center gap-2 text-sm">
                <?php if (auth()->loggedIn()): ?>
                    <span class="text-slate-500"><?= esc(auth()->user()->username ?? auth()->user()->email) ?></span>
                    <a href="<?= site_url('logout') ?>" class="rounded-lg px-3 py-2 hover:bg-slate-100">Log out</a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="rounded-lg px-3 py-2 hover:bg-slate-100">Log in</a>
                    <a href="<?= site_url('register') ?>" class="rounded-lg bg-brand-600 px-3 py-2 font-medium text-white hover:bg-brand-700">Register</a>
                <?php endif ?>
            </div>
        </nav>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-10">
        <?= $this->renderSection('content') ?>
    </main>
    <footer class="py-8 text-center text-xs text-slate-400">Demo project · fictional institution and data</footer>
</body>
</html>
