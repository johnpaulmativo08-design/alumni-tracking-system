<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Hero: campus image with institutional welcome -->
<section class="photo photo-shade-left relative min-h-[34rem] lg:min-h-[38rem]">
    <img src="<?= campus_img('hall') ?>" alt="Northbridge State University main hall at dusk" class="absolute inset-0">
    <?php if (is_placeholder_img('hall')): ?><span class="placeholder-note">Illustration — replace with campus photo</span><?php endif ?>
    <div class="relative z-[1] mx-auto flex min-h-[34rem] max-w-7xl flex-col justify-center px-4 py-16 text-white lg:min-h-[38rem]">
        <p class="eyebrow !text-gold-300">Office of Alumni Affairs · Since 1952</p>
        <h1 class="mt-4 max-w-3xl font-serif text-[2.6rem] leading-[1.08] font-semibold sm:text-6xl">Once a Northbridger,<br><span class="text-gold-300 italic">always</span> a Northbridger.</h1>
        <p class="mt-6 max-w-xl text-lg text-brand-100">The official home of Northbridge State University graduates — stay connected with classmates, keep your career story current, and help shape the next generation.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <?php if (auth()->loggedIn()): ?>
                <a href="<?= site_url('dashboard') ?>" class="btn-gold btn-lg">Go to my portal <?= icon('arrow-right') ?></a>
            <?php else: ?>
                <a href="<?= site_url('register') ?>" class="btn-gold btn-lg">Join the alumni network <?= icon('arrow-right') ?></a>
                <a href="<?= site_url('login') ?>" class="btn-light btn-lg">Alumni portal log in</a>
            <?php endif ?>
        </div>
    </div>
</section>

<!-- Institutional facts band (real figures) -->
<section class="relative z-[2] mx-auto -mt-14 max-w-6xl px-4">
    <div class="grid overflow-hidden rounded-xl bg-white shadow-[var(--shadow-pop)] sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ([
            [number_format($facts['graduates']), 'graduates on record', 'school'],
            [number_format($facts['members']), 'verified alumni members', 'users'],
            [(string) $facts['programs'], 'degree programs in ' . $facts['colleges'] . ' colleges', 'books'],
            [$facts['rate'] !== null ? $facts['rate'] . '%' : '—', 'of alumni in the workforce are employed', 'briefcase'],
        ] as $i => [$n, $l, $ic]): ?>
            <div class="flex items-center gap-4 p-6 <?= $i ? 'border-t-[1.5px] border-sand sm:border-t-0 sm:border-l' : '' ?>">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-brand-50 text-gold-600"><?= icon($ic, 'text-2xl') ?></span>
                <div><p class="font-serif text-3xl leading-none font-semibold text-brand-900"><?= esc($n) ?></p><p class="mt-1 text-sm text-[#566173]"><?= esc($l) ?></p></div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<!-- Quick links -->
<section class="mx-auto max-w-7xl px-4 pt-20">
    <?= view('partials/section_head', ['eyebrow' => 'For our graduates', 'heading' => 'Everything alumni need, in one place']) ?>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ([
            ['register', 'id-badge-2', 'Join the network', 'Verify with your student number and unlock the alumni portal.'],
            ['events', 'calendar-event', 'Events and reunions', 'Homecomings, batch reunions and career talks on campus.'],
            ['careers', 'building-store', 'Career opportunities', $jobs . ' openings shared by alumni and partner employers.'],
            ['alumni-directory', 'address-book', 'Find a classmate', 'Search alumni who chose to be listed publicly.'],
        ] as [$url, $ic, $t, $d]): ?>
            <a href="<?= site_url($url) ?>" class="card group flex flex-col p-6">
                <span class="grid h-12 w-12 place-items-center rounded-lg bg-brand-800 text-gold-300 transition group-hover:bg-gold-400 group-hover:text-brand-900"><?= icon($ic, 'text-2xl') ?></span>
                <p class="mt-5 font-serif text-xl font-semibold text-brand-900"><?= esc($t) ?></p>
                <p class="mt-1 flex-1 text-sm text-[#4d5869]"><?= esc($d) ?></p>
                <span class="go mt-4">Open <?= icon('arrow-right') ?></span>
            </a>
        <?php endforeach ?>
    </div>
</section>

<!-- Alumni spotlight (editorial) -->
<?php if ($featured): ?>
<section class="mx-auto max-w-7xl px-4 pt-24">
    <?= view('partials/section_head', ['eyebrow' => 'Alumni spotlight', 'heading' => 'Stories from Northbridgers', 'link' => 'stories', 'linkLabel' => 'All alumni stories']) ?>
    <div class="grid gap-6 lg:grid-cols-[1.35fr_1fr]">
        <a href="<?= site_url('stories/' . $featured->slug) ?>" class="group relative block overflow-hidden rounded-xl">
            <div class="photo photo-shade aspect-[16/10]"><img src="<?= story_img($featured->image_path, (int) $featured->id) ?>" alt=""></div>
            <div class="absolute inset-x-0 bottom-0 z-[1] p-7 text-white">
                <span class="badge-gold"><?= icon('award') ?>Featured<?= $featured->program ? ' · ' . esc($featured->program) . ($featured->batch_year ? " '" . substr((string) $featured->batch_year, -2) : '') : '' ?></span>
                <h3 class="mt-3 max-w-xl font-serif text-[1.9rem] leading-tight font-semibold"><?= esc($featured->title) ?></h3>
                <p class="mt-2 max-w-xl text-brand-100"><?= esc($featured->excerpt) ?></p>
                <span class="go mt-4 !text-gold-300">Read the story <?= icon('arrow-right') ?></span>
            </div>
        </a>
        <div class="flex flex-col gap-4">
            <?php foreach ($stories as $s): ?>
                <a href="<?= site_url('stories/' . $s->slug) ?>" class="card group flex gap-4 overflow-hidden p-3">
                    <div class="photo h-24 w-32 shrink-0 rounded-lg"><img src="<?= story_img($s->image_path, (int) $s->id) ?>" alt=""></div>
                    <div class="min-w-0 py-1">
                        <p class="text-xs font-semibold tracking-wide text-gold-600 uppercase"><?= esc($s->program ?? 'Alumni') ?><?= $s->batch_year ? ' · Batch ' . esc($s->batch_year) : '' ?></p>
                        <p class="mt-1 line-clamp-2 font-serif text-lg leading-snug font-semibold text-brand-900"><?= esc($s->title) ?></p>
                    </div>
                </a>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<!-- News + events, two columns -->
<section class="mx-auto mt-24 max-w-7xl px-4">
    <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr]">
        <div>
            <?= view('partials/section_head', ['eyebrow' => 'From the Alumni Office', 'heading' => 'News and announcements', 'link' => 'news', 'linkLabel' => 'All news']) ?>
            <div class="divide-y-[1.5px] divide-sand border-y-[1.5px] border-sand">
                <?php foreach ($news as $n): ?>
                    <a href="<?= site_url('news/' . $n->id) ?>" class="group grid gap-1 py-5 sm:grid-cols-[7rem_1fr]">
                        <p class="text-sm font-semibold text-gold-700"><?= esc(date('M j, Y', strtotime($n->published_at))) ?></p>
                        <div>
                            <p class="font-serif text-xl font-semibold text-brand-900 group-hover:underline"><?= esc($n->title) ?></p>
                            <p class="mt-1 line-clamp-2 text-sm text-[#4d5869]"><?= esc($n->body) ?></p>
                        </div>
                    </a>
                <?php endforeach ?>
            </div>
        </div>
        <div>
            <?= view('partials/section_head', ['eyebrow' => 'Mark your calendar', 'heading' => 'Upcoming events', 'link' => 'events', 'linkLabel' => 'All events']) ?>
            <div class="space-y-3">
                <?php foreach ($events as $e): ?>
                    <a href="<?= site_url('events/' . $e->id) ?>" class="card group flex items-center gap-4 p-4">
                        <?= view('partials/date_tile', ['date' => $e->starts_at]) ?>
                        <div class="min-w-0"><p class="font-semibold text-brand-900"><?= esc($e->title) ?></p><p class="truncate text-sm text-[#566173]"><?= esc(date('D, g:i A', strtotime($e->starts_at))) ?> · <?= esc($e->venue) ?></p></div>
                        <?= icon('chevron-right', 'ml-auto text-[#b5ad9f] transition group-hover:translate-x-1') ?>
                    </a>
                <?php endforeach ?>
                <?php if (! $events): ?><p class="muted">New events will be announced soon.</p><?php endif ?>
            </div>
        </div>
    </div>
</section>

<!-- Homecoming banner -->
<section class="mx-auto mt-24 max-w-7xl px-4">
    <div class="photo photo-shade-left relative overflow-hidden rounded-xl">
        <img src="<?= campus_img('reunion') ?>" alt="Alumni gathered at the Grand Homecoming" class="absolute inset-0">
        <?php if (is_placeholder_img('reunion')): ?><span class="placeholder-note">Illustration — replace with event photo</span><?php endif ?>
        <div class="relative z-[1] grid gap-8 p-8 text-white sm:p-12 lg:grid-cols-[1.4fr_1fr]">
            <div>
                <p class="eyebrow !text-gold-300">Graduate Tracer Study</p>
                <h2 class="mt-3 font-serif text-4xl leading-tight font-semibold">Your story shapes our programs.</h2>
                <p class="mt-3 max-w-lg text-brand-100">Each year, graduates tell us where their degree has taken them. The answers guide curriculum reviews and CHED accreditation — and it takes about five minutes.</p>
                <a href="<?= site_url(auth()->loggedIn() ? 'alumni/surveys' : 'register') ?>" class="btn-gold mt-6"><?= auth()->loggedIn() ? 'Answer the tracer study' : 'Join to take part' ?> <?= icon('arrow-right') ?></a>
            </div>
            <div class="self-end rounded-xl border-[1.5px] border-white/15 bg-white/10 p-6 backdrop-blur">
                <p class="text-sm text-brand-100">How joining works</p>
                <ol class="mt-3 space-y-3 text-sm">
                    <?php foreach (['Sign up with your student number and birthdate.', 'The Alumni Office verifies your record.', 'Your alumni portal, events and services open up.'] as $i => $s): ?>
                        <li class="flex gap-3"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-gold-400 text-xs font-bold text-brand-900"><?= $i + 1 ?></span><?= esc($s) ?></li>
                    <?php endforeach ?>
                </ol>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
