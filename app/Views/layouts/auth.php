<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => trim(strip_tags($this->renderSection('title'))) ?: 'Account']) ?>
</head>
<body class="min-h-screen font-sans">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-brand-800 p-12 text-white lg:flex lg:flex-col">
            <div class="absolute -top-24 -right-24 h-80 w-80 rounded-full bg-gold-500/15"></div>
            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-white/5"></div>
            <a href="<?= site_url('/') ?>" class="relative flex items-center gap-3">
                <?= view('partials/logo', ['size' => 'h-11 w-11']) ?>
                <span class="leading-tight"><span class="block font-serif text-xl font-semibold">Northbridge</span><span class="block text-xs tracking-wide text-gold-300">State University · Alumni</span></span>
            </a>
            <div class="relative mt-auto max-w-md">
                <p class="eyebrow !text-gold-300">Once a Northbridger, always</p>
                <p class="mt-3 font-serif text-4xl leading-tight font-semibold">Stay connected with the community that shaped you.</p>
                <p class="mt-4 text-brand-100">Update your career, answer the graduate tracer study, and find events and job openings from fellow alumni.</p>
                <div class="mt-8 flex gap-8 text-sm">
                    <div><p class="font-serif text-3xl font-semibold text-gold-300">2,100+</p><p class="text-brand-200">graduates on record</p></div>
                    <div><p class="font-serif text-3xl font-semibold text-gold-300">14</p><p class="text-brand-200">degree programs</p></div>
                </div>
            </div>
            <p class="relative mt-10 text-xs text-brand-300">Demo project · fictional institution and data</p>
        </aside>
        <main class="flex flex-col items-center justify-center px-4 py-10 sm:px-8">
            <a href="<?= site_url('/') ?>" class="mb-8 flex items-center gap-2.5 lg:hidden">
                <?= view('partials/logo', ['size' => 'h-10 w-10']) ?>
                <span class="font-serif text-lg font-semibold text-brand-900">Northbridge Alumni</span>
            </a>
            <div class="animate-rise w-full max-w-md">
                <?= $this->renderSection('main') ?>
            </div>
            <p class="mt-8 text-xs text-stone-400 lg:hidden">Demo project · fictional institution and data</p>
        </main>
    </div>
</body>
</html>
