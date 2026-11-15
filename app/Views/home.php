<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="relative overflow-hidden">
    <div class="absolute -top-40 -right-32 h-[28rem] w-[28rem] rounded-full bg-gold-200/40 blur-3xl"></div>
    <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-14 lg:grid-cols-2 lg:py-20">
        <div>
            <p class="eyebrow">Office of Alumni Affairs</p>
            <h1 class="mt-3 font-serif text-4xl leading-tight font-semibold text-brand-900 sm:text-5xl">Once a Northbridger, <span class="text-gold-600">always</span> a Northbridger.</h1>
            <p class="mt-5 max-w-xl text-lg text-stone-600">Keep your career story current, answer the graduate tracer study, and stay close to classmates through events, a job board and the alumni directory.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <?php if (auth()->loggedIn()): ?>
                    <a href="<?= site_url('dashboard') ?>" class="btn-primary btn-lg">Go to my dashboard <?= icon('arrow-right') ?></a>
                <?php else: ?>
                    <a href="<?= site_url('register') ?>" class="btn-primary btn-lg">Create your alumni account <?= icon('arrow-right') ?></a>
                    <a href="<?= site_url('login') ?>" class="btn-secondary btn-lg">Log in</a>
                <?php endif ?>
            </div>
            <p class="mt-4 flex items-center gap-2 text-sm text-stone-500"><?= icon('shield-check', 'text-emerald-700') ?>Verified against the Registrar's records · RA 10173 compliant</p>
        </div>

        <div class="relative">
            <div class="card relative rotate-1 p-6">
                <div class="flex items-center gap-3">
                    <?= initials_avatar('Maria', 'Santos', 'h-12 w-12 text-base') ?>
                    <div><p class="font-semibold text-brand-900">Maria Santos</p><p class="text-sm text-stone-500">BS Information Technology · Batch 2022</p></div>
                    <span class="badge-green ml-auto"><?= icon('circle-check') ?>Verified</span>
                </div>
                <div class="mt-5 rounded-xl bg-cream p-4">
                    <p class="text-xs text-stone-500">Current role</p>
                    <p class="font-medium">Junior Web Developer · Clarkfield Software Solutions</p>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-brand-50 p-3"><p class="font-serif text-2xl font-semibold text-brand-800">3</p><p class="text-xs text-stone-500">months to first job</p></div>
                    <div class="rounded-xl bg-gold-50 p-3"><p class="font-serif text-2xl font-semibold text-gold-700">2</p><p class="text-xs text-stone-500">events joined</p></div>
                    <div class="rounded-xl bg-emerald-50 p-3"><p class="font-serif text-2xl font-semibold text-emerald-800">✓</p><p class="text-xs text-stone-500">tracer study</p></div>
                </div>
            </div>
            <div class="card absolute -bottom-6 -left-4 hidden w-56 -rotate-2 p-4 sm:block">
                <p class="flex items-center gap-2 text-sm font-medium text-brand-900"><?= icon('calendar-event', 'text-gold-600') ?>Grand Alumni Homecoming</p>
                <p class="mt-1 text-xs text-stone-500">Dec 13 · University Gymnasium</p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-10">
    <p class="eyebrow text-center">What you can do</p>
    <h2 class="mt-2 text-center font-serif text-3xl font-semibold text-brand-900">One home for every graduate</h2>
    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ([
            ['briefcase-2', 'Track your career', 'Record jobs, further studies and board exams in a few taps.'],
            ['clipboard-check', 'Graduate tracer study', 'Answer the CHED tracer survey that shapes our programs.'],
            ['calendar-event', 'Events and reunions', 'RSVP to homecomings, career talks and batch reunions.'],
            ['building-store', 'Jobs from alumni', 'Find openings shared by fellow Northbridgers.'],
        ] as [$ic, $t, $d]): ?>
            <div class="card-pad">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-800 text-gold-300"><?= icon($ic, 'text-xl') ?></span>
                <p class="mt-4 font-serif text-lg font-semibold text-brand-900"><?= esc($t) ?></p>
                <p class="mt-1 text-sm text-stone-600"><?= esc($d) ?></p>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-10">
    <div class="grid items-center gap-8 rounded-3xl bg-brand-800 p-8 text-white sm:p-12 lg:grid-cols-[1.4fr_1fr]">
        <div>
            <h2 class="font-serif text-3xl font-semibold">How joining works</h2>
            <ol class="mt-6 space-y-4">
                <?php foreach ([
                    ['Sign up with your student number and birthdate.', 'We match them with the Registrar\'s list of graduates.'],
                    ['The Alumni Office verifies your account.', 'Usually within 2–3 working days.'],
                    ['Update your career and join the community.', 'Surveys, events, jobs and the directory open up.'],
                ] as $i => [$a, $b]): ?>
                    <li class="flex gap-4"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gold-400 font-bold text-brand-900"><?= $i + 1 ?></span><span><span class="font-medium"><?= esc($a) ?></span><br><span class="text-sm text-brand-200"><?= esc($b) ?></span></span></li>
                <?php endforeach ?>
            </ol>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 text-center">
            <p class="font-serif text-5xl font-semibold text-gold-300">78%</p>
            <p class="mt-1 text-sm text-brand-100">of verified alumni are employed or self-employed</p>
            <?php if (! auth()->loggedIn()): ?><a href="<?= site_url('register') ?>" class="btn-gold mt-6 w-full">Join now</a><?php endif ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
