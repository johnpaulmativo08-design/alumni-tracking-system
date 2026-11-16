<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => trim(strip_tags($this->renderSection('title'))) ?: 'Account']) ?>
</head>
<body class="min-h-screen font-sans">
    <div class="grid min-h-screen lg:grid-cols-[1.1fr_1fr]">
        <aside class="photo photo-shade-left relative hidden lg:block">
            <img src="<?= campus_img('hall') ?>" alt="Northbridge State University main hall at dusk">
            <?php if (is_placeholder_img('hall')): ?><span class="placeholder-note">Illustration — replace with campus photo</span><?php endif ?>
            <div class="absolute inset-0 z-[1] flex flex-col p-12 text-white">
                <a href="<?= site_url('/') ?>" class="flex items-center gap-3">
                    <?= view('partials/logo', ['size' => 'h-14 w-12']) ?>
                    <span class="leading-tight"><span class="block font-serif text-xl font-semibold">Northbridge State University</span><span class="text-[11px] tracking-[0.18em] text-gold-300 uppercase">Alumni Association</span></span>
                </a>
                <div class="mt-auto max-w-lg">
                    <p class="eyebrow !text-gold-300">Once a Northbridger, always</p>
                    <p class="mt-4 font-serif text-[2.6rem] leading-[1.1] font-semibold">Welcome home to the community that shaped you.</p>
                    <p class="mt-4 text-brand-100">Keep your career story current, answer the graduate tracer study, and stay close to classmates, events and opportunities.</p>
                </div>
            </div>
        </aside>
        <main class="flex flex-col justify-center px-4 py-10 sm:px-10">
            <a href="<?= site_url('/') ?>" class="mb-8 flex items-center gap-3 self-center lg:hidden">
                <?= view('partials/logo', ['size' => 'h-12 w-11']) ?>
                <span class="leading-tight"><span class="block font-serif text-lg font-semibold text-brand-900">Northbridge State University</span><span class="text-[11px] tracking-[0.18em] text-gold-600 uppercase">Alumni Association</span></span>
            </a>
            <div class="enter mx-auto w-full max-w-md">
                <?= $this->renderSection('main') ?>
            </div>
            <p class="mt-10 text-center text-xs text-[#6b7585]"><a href="<?= site_url('/') ?>" class="hover:text-brand-800">← Back to the alumni website</a></p>
        </main>
    </div>
</body>
</html>
