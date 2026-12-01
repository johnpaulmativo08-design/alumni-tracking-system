<?php
$user  = auth()->user();
$path  = '/' . trim(uri_string(), '/');
// Remember this page so the public site can offer "Back to …" (see layouts/public.php)
if (strtolower(service('request')->getMethod()) === 'get') {
    session()->set('return_to', ['url' => current_url(true)->__toString(), 'label' => 'My portal' . (isset($title) ? ' · ' . $title : '')]);
}
$db    = db_connect();
$me    = $db->table('alumni_profiles ap')->select('ap.*, p.code AS program_code')->join('programs p', 'p.id = ap.program_id')
    ->where('ap.user_id', $user->id)->where('ap.deleted_at', null)->get()->getRow();
$unread  = \App\Libraries\Notify::unreadCount((int) $user->id);
$surveys = $me && $me->verification_status === 'verified' ? count(\App\Libraries\SurveyTargets::openFor($me)) : 0;

// [href, label, icon, badge]
$nav = [
    'My portal' => [
        ['/alumni', 'Home', 'home', 0],
        ['/alumni/profile', 'My profile', 'user-circle', 0],
        ['/alumni/career', 'Career', 'briefcase-2', 0],
        ['/alumni/documents', 'Document requests', 'file-certificate', 0],
    ],
    'Community' => [
        ['/alumni/community', 'Community', 'messages', 0],
        ['/alumni/directory', 'Alumni directory', 'address-book', 0],
        ['/alumni/events', 'Events and reunions', 'calendar-event', 0],
        ['/alumni/jobs', 'Job opportunities', 'building-store', 0],
        ['/alumni/surveys', 'Tracer surveys', 'clipboard-check', $surveys],
    ],
    'University' => [
        ['/stories', 'Alumni stories', 'award', 0],
        ['/news', 'News', 'news', 0],
    ],
];
$active = static fn (string $href) => $href === '/alumni' ? $path === '/alumni' : str_starts_with($path, $href);
$crumbs = ['Alumni portal'];
foreach ($nav as $section => $items) {
    foreach ($items as [$href, $label]) {
        if ($href !== '/alumni' && $active($href)) {
            $crumbs = ['Alumni portal', $section, $label];
        }
    }
}
if (str_starts_with($path, '/alumni/notifications')) {
    $crumbs = ['Alumni portal', 'Notifications'];
} elseif (str_starts_with($path, '/alumni/privacy') || str_starts_with($path, '/account')) {
    $crumbs = ['Alumni portal', 'Account settings'];
}
$guide  = page_guide();
$name   = $me ? $me->first_name . ' ' . $me->last_name : (string) $user->email;
$avatar = $me ? initials_avatar($me->first_name, $me->last_name, 'h-9 w-9 text-sm', $me->photo_path ? site_url('media/photo/' . $me->id) : null)
              : '<span class="grid h-9 w-9 place-items-center rounded-full bg-brand-50 text-gold-800">' . icon('user') . '</span>';
?>
<!doctype html>
<html lang="en">
<head>
    <?= view('partials/head', ['title' => $title ?? 'Alumni portal']) ?>
    <?= $this->renderSection('head') ?>
</head>
<body class="min-h-screen pb-20 font-sans lg:pb-0">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-3 focus:py-2">Skip to content</a>
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-brand-950/50 backdrop-blur-sm lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[17rem] -translate-x-full flex-col bg-brand-800 text-white shadow-2xl transition-transform duration-300 lg:translate-x-0 lg:shadow-none" style="transition-timing-function: var(--ease-fluid)">
        <a href="<?= site_url('alumni') ?>" class="flex items-center gap-3 px-5 pt-5 pb-4">
            <?= view('partials/logo', ['size' => 'h-12 w-10']) ?>
            <span class="leading-tight">
                <span class="block font-serif text-[1.35rem] font-semibold"><span class="font-normal text-brand-200">my</span>Northbridge</span>
                <span class="block text-[10px] font-semibold tracking-[0.2em] text-gold-300 uppercase">Alumni portal</span>
            </span>
        </a>
        <div class="mx-5 mb-3 h-px bg-gradient-to-r from-gold-400/70 via-gold-400/20 to-transparent"></div>
        <nav class="flex-1 space-y-5 overflow-y-auto px-4 pb-6" aria-label="Alumni portal">
            <?php foreach ($nav as $heading => $items): ?>
                <div>
                    <p class="px-3 pb-1.5 text-[10.5px] font-semibold tracking-[0.18em] text-brand-300 uppercase"><?= esc($heading) ?></p>
                    <?php foreach ($items as [$href, $label, $ic, $badge]): ?>
                        <?php $on = $active($href); ?>
                        <a href="<?= site_url(ltrim($href, '/')) ?>" class="nav-link <?= $on ? 'nav-link-active' : '' ?>" <?= $on ? 'aria-current="page"' : '' ?>>
                            <?= icon($ic, 'text-[19px] ' . ($on ? 'text-gold-300' : 'text-brand-300')) ?>
                            <span class="flex-1"><?= esc($label) ?></span>
                            <?php if ($badge): ?><span class="rounded-full bg-gold-400 px-2 py-0.5 text-[11px] font-bold text-brand-900"><?= $badge ?></span><?php endif ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </nav>
        <div class="border-t-[1.5px] border-white/20 p-3">
            <details data-menu class="relative">
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-2 py-2 hover:bg-white/5">
                    <?= $avatar ?>
                    <span class="min-w-0 flex-1 leading-tight"><span class="block truncate text-sm font-medium"><?= esc($name) ?></span><span class="block truncate text-xs text-brand-300"><?= $me ? esc($me->program_code . ' · Batch ' . $me->batch_year) : 'Alumni' ?></span></span>
                    <?= icon('selector', 'text-brand-300') ?>
                </summary>
                <div class="absolute bottom-full left-0 z-50 mb-2 w-full overflow-hidden rounded-xl border-[1.5px] border-sand bg-white py-1 text-sm text-ink shadow-[var(--shadow-pop)]" style="transform-origin: bottom left">
                    <a href="<?= site_url('alumni/profile') ?>" class="flex items-center gap-2 px-4 py-2 hover:bg-cream"><?= icon('user-circle', 'text-brand-600') ?>My profile</a>
                    <a href="<?= site_url('alumni/privacy') ?>" class="flex items-center gap-2 px-4 py-2 hover:bg-cream"><?= icon('shield-lock', 'text-brand-600') ?>Privacy and my data</a>
                    <a href="<?= site_url('account/password') ?>" class="flex items-center gap-2 px-4 py-2 hover:bg-cream"><?= icon('key', 'text-brand-600') ?>Change password</a>
                    <a href="<?= site_url('/') ?>" class="flex items-center gap-2 px-4 py-2 hover:bg-cream"><?= icon('world', 'text-brand-600') ?>Alumni website</a>
                    <div class="my-1 h-px bg-cream-100"></div>
                    <a href="<?= site_url('logout') ?>" class="flex items-center gap-2 px-4 py-2 text-[#8a2a24] hover:bg-[#f8e7e5]"><?= icon('logout') ?>Log out</a>
                </div>
            </details>
        </div>
    </aside>

    <div class="lg:pl-[17rem]">
        <header class="sticky top-0 z-20 border-b-[1.5px] border-sand bg-cream/90 backdrop-blur">
            <div class="flex items-center gap-3 px-4 py-3 sm:px-8">
                <button id="sidebar-toggle" type="button" class="btn-secondary !px-2.5 lg:hidden" aria-label="Open menu" aria-controls="sidebar"><?= icon('menu-2', 'text-lg') ?></button>
                <form action="<?= site_url('alumni/directory') ?>" method="get" class="relative max-w-md flex-1" role="search">
                    <?= icon('search', 'pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#6b7585]') ?>
                    <input type="search" name="q" placeholder="Search alumni by name, company or role" aria-label="Search alumni" class="input !rounded-full !bg-white !pl-10">
                </form>
                <a href="<?= site_url('alumni/notifications') ?>" class="relative ml-auto grid h-10 w-10 place-items-center rounded-full border-[1.5px] border-sand bg-white text-brand-800 transition hover:border-gold-300 hover:text-gold-700" aria-label="Notifications<?= $unread ? " ({$unread} unread)" : '' ?>">
                    <?= icon('bell', 'text-lg') ?>
                    <?php if ($unread): ?><span class="absolute -top-1 -right-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#9b2c2c] px-1 text-[10px] font-bold text-white ring-2 ring-cream"><?= $unread > 9 ? '9+' : $unread ?></span><?php endif ?>
                </a>
                <a href="<?= site_url('alumni/profile') ?>" class="hidden sm:block" aria-label="My profile"><?= $avatar ?></a>
            </div>
        </header>

        <?php if ($path !== '/alumni'): ?>
            <div class="border-b-[1.5px] border-sand bg-white/60 px-4 py-3 sm:px-8">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-[12.5px] text-[#6b7585]">
                    <?php foreach ($crumbs as $i => $c): ?>
                        <?php if ($i > 0): ?><?= icon('chevron-right', 'text-[12px]') ?><?php endif ?>
                        <?php if ($i === 0): ?><a href="<?= site_url('alumni') ?>" class="hover:text-brand-800"><?= esc($c) ?></a>
                        <?php else: ?><span class="<?= $i === count($crumbs) - 1 ? 'font-semibold text-brand-900' : '' ?>"><?= esc($c) ?></span><?php endif ?>
                    <?php endforeach ?>
                </nav>
                <?php if ($guide): ?><p class="mt-1 flex items-start gap-2 text-sm text-[#4d5869]"><?= icon($guide[0], 'mt-0.5 text-gold-600') ?><?= esc($guide[1]) ?></p><?php endif ?>
            </div>
        <?php endif ?>

        <main id="main" class="mx-auto max-w-6xl px-4 py-6 sm:px-8 sm:py-8">
            <?= view('partials/flash') ?>
            <div class="enter"><?= $this->renderSection('content') ?></div>
        </main>
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-30 border-t-[1.5px] border-sand bg-white/95 backdrop-blur lg:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Alumni (mobile)">
        <div class="grid grid-cols-5">
            <?php foreach ([['/alumni', 'Home', 'home'], ['/alumni/career', 'Career', 'briefcase-2'], ['/alumni/surveys', 'Surveys', 'clipboard-check'], ['/alumni/events', 'Events', 'calendar-event'], ['/alumni/community', 'Community', 'messages']] as [$href, $label, $ic]): ?>
                <?php $on = $active($href); ?>
                <a href="<?= site_url(ltrim($href, '/')) ?>" class="relative flex flex-col items-center gap-0.5 py-2 text-[11px] <?= $on ? 'font-semibold text-brand-900' : 'text-[#6b7585]' ?>">
                    <?php if ($on): ?><span class="absolute top-0 h-[3px] w-8 rounded-b bg-gold-400"></span><?php endif ?>
                    <?= icon($ic, 'text-[22px] ' . ($on ? 'text-brand-800' : '')) ?><?= esc($label) ?>
                </a>
            <?php endforeach ?>
        </div>
    </nav>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
