<?php
$user  = auth()->user();
$path  = '/' . trim(uri_string(), '/');
$me    = db_connect()->table('alumni_profiles')->select('id, first_name, last_name, photo_path, verification_status')->where('user_id', $user->id)->get()->getRow();
// [href, label, icon, in mobile bar?]
$links = [
    ['/alumni', 'Home', 'home', true],
    ['/alumni/career', 'Career', 'briefcase-2', true],
    ['/alumni/surveys', 'Surveys', 'clipboard-check', true],
    ['/alumni/events', 'Events', 'calendar-event', true],
    ['/alumni/jobs', 'Jobs', 'building-store', false],
    ['/alumni/directory', 'Directory', 'address-book', false],
];
$active = static fn (string $href) => $href === '/alumni' ? $path === '/alumni' : str_starts_with($path, $href);
$avatar = $me ? initials_avatar($me->first_name, $me->last_name, 'h-9 w-9 text-sm', $me->photo_path ? site_url('media/photo/' . $me->id) : null)
              : '<span class="grid h-9 w-9 place-items-center rounded-full bg-gold-100 text-gold-800">' . icon('user') . '</span>';
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Alumni']) ?>
    <?= $this->renderSection('head') ?>
</head>
<body class="min-h-screen pb-20 font-sans md:pb-0">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-3 focus:py-2">Skip to content</a>
    <header class="sticky top-0 z-30 border-b border-sand bg-cream/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center gap-4 px-4 py-3">
            <a href="<?= site_url('alumni') ?>" class="flex items-center gap-2.5">
                <?= view('partials/logo', ['size' => 'h-9 w-9']) ?>
                <span class="hidden leading-tight sm:block">
                    <span class="block font-serif text-base font-semibold text-brand-900">Northbridge</span>
                    <span class="block text-[11px] tracking-wide text-gold-600">Alumni Portal</span>
                </span>
            </a>
            <nav class="ml-4 hidden flex-1 items-center gap-1 md:flex" aria-label="Alumni">
                <?php foreach ($links as [$href, $label, $ic]): ?>
                    <?php $on = $active($href); ?>
                    <a href="<?= site_url(ltrim($href, '/')) ?>" <?= $on ? 'aria-current="page"' : '' ?>
                       class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm <?= $on ? 'bg-brand-800 font-medium text-white' : 'text-stone-600 hover:bg-white hover:text-brand-800' ?>">
                        <?= icon($ic, 'text-base') ?><?= esc($label) ?>
                    </a>
                <?php endforeach ?>
            </nav>
            <details data-menu class="relative ml-auto">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full p-0.5 pr-2 hover:bg-white" aria-label="Account menu">
                    <?= $avatar ?><?= icon('chevron-down', 'text-stone-400') ?>
                </summary>
                <div class="absolute right-0 z-40 mt-2 w-60 overflow-hidden rounded-2xl border border-sand bg-white py-2 shadow-[var(--shadow-pop)]">
                    <p class="truncate px-4 pt-1 pb-2 text-xs text-stone-500"><?= esc($user->email) ?></p>
                    <a href="<?= site_url('alumni/profile') ?>" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-cream"><?= icon('user-circle', 'text-lg text-brand-600') ?>My profile</a>
                    <a href="<?= site_url('alumni/jobs') ?>" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-cream md:hidden"><?= icon('building-store', 'text-lg text-brand-600') ?>Jobs</a>
                    <a href="<?= site_url('alumni/directory') ?>" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-cream md:hidden"><?= icon('address-book', 'text-lg text-brand-600') ?>Directory</a>
                    <a href="<?= site_url('alumni/privacy') ?>" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-cream"><?= icon('shield-lock', 'text-lg text-brand-600') ?>My data and privacy</a>
                    <a href="<?= site_url('account/password') ?>" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-cream"><?= icon('key', 'text-lg text-brand-600') ?>Change password</a>
                    <div class="my-1 h-px bg-cream-100"></div>
                    <a href="<?= site_url('logout') ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-red-700 hover:bg-red-50"><?= icon('logout', 'text-lg') ?>Log out</a>
                </div>
            </details>
        </div>
    </header>

    <main id="main" class="mx-auto max-w-6xl px-4 py-6 sm:py-8">
        <?= view('partials/flash') ?>
        <?= page_guide_bar() ?>
        <?= $this->renderSection('content') ?>
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-sand bg-white/95 backdrop-blur md:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Alumni (mobile)">
        <div class="grid grid-cols-5">
            <?php foreach (array_filter($links, static fn ($l) => $l[3]) as [$href, $label, $ic]): ?>
                <?php $on = $active($href); ?>
                <a href="<?= site_url(ltrim($href, '/')) ?>" class="flex flex-col items-center gap-0.5 py-2 text-[11px] <?= $on ? 'font-semibold text-brand-800' : 'text-stone-500' ?>">
                    <?= icon($ic, 'text-[22px] ' . ($on ? 'text-gold-600' : '')) ?><?= esc($label) ?>
                </a>
            <?php endforeach ?>
            <a href="<?= site_url('alumni/profile') ?>" class="flex flex-col items-center gap-0.5 py-2 text-[11px] <?= $active('/alumni/profile') ? 'font-semibold text-brand-800' : 'text-stone-500' ?>">
                <?= icon('user-circle', 'text-[22px] ' . ($active('/alumni/profile') ? 'text-gold-600' : '')) ?>Profile
            </a>
        </div>
    </nav>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
