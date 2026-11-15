<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => trim(strip_tags($this->renderSection('title'))) ?: 'Account']) ?>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="<?= site_url('/') ?>" class="mb-6 flex items-center gap-2 text-lg font-semibold text-brand-700">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-sm font-bold text-white">NB</span>
            Northbridge Alumni
        </a>
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <?= $this->renderSection('main') ?>
        </div>
        <p class="mt-6 text-xs text-slate-400">Demo project · fictional institution and data</p>
    </div>
</body>
</html>
