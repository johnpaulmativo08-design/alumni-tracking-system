<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php if (! $profile): ?>
    <?= empty_state('user-question', 'Your alumni profile isn\'t set up yet', 'Please contact the Alumni Office so they can link your account to the Registrar\'s records.') ?>
<?php else: ?>
<?php
$verified = $profile->verification_status === 'verified';
$hour     = (int) date('G');
$greet    = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
// [label, done?, url, why, button]
$checks = [
    ['Add your mobile number', (bool) $profile->contact_no, 'alumni/profile', 'So the Alumni Office can reach you about reunions and records.', 'Update profile'],
    ['Tell us what you\'re doing now', (bool) $job, $job ? 'alumni/career' : 'alumni/career/jobs/new', 'Working, studying or looking — it counts toward the tracer study.', 'Add current status'],
    ['Answer the tracer survey', $verified && ($pendingSurveys ?? 0) === 0, 'alumni/surveys', $verified ? 'About five minutes. Your answers keep our programs accredited.' : 'Opens once the Alumni Office verifies your account.', 'Start survey'],
    ['RSVP to an event', ! empty($hasRsvp), 'alumni/events', 'Homecomings, career talks and batch reunions.', 'See events'],
    ['Add a profile photo', (bool) $profile->photo_path, 'alumni/profile', 'Helps classmates recognize you in the directory.', 'Upload photo'],
];
$done = count(array_filter($checks, static fn ($c) => $c[1]));
$next = null;
foreach ($checks as $i => $c) {
    if (! $c[1] && ! ($i === 2 && ! $verified)) { $next = $i; break; }
}
$menus = [
    'My career'   => [['alumni/career/jobs/new', 'Update current status', 'briefcase-2'], ['alumni/career/education/new', 'Add further studies', 'school'], ['alumni/career/eligibility/new', 'Add a license or exam', 'certificate'], ['alumni/career', 'Career history', 'timeline']],
    'Records'     => [['alumni/documents', 'Request a document', 'file-certificate'], ['alumni/profile', 'My profile', 'user-circle'], ['alumni/privacy', 'Privacy and my data', 'shield-lock']],
    'Community'   => [['alumni/community', 'Community feed', 'messages'], ['alumni/directory', 'Alumni directory', 'address-book'], ['alumni/directory?batch=' . $profile->batch_year . '&program=' . $profile->program_id, 'My batchmates', 'users'], ['alumni/jobs', 'Job opportunities', 'building-store']],
    'University'  => [['events', 'Events and reunions', 'calendar-event'], ['news', 'News', 'news'], ['stories', 'Alumni stories', 'award'], ['contact', 'Contact the Alumni Office', 'mail']],
];
?>

<!-- Welcome banner -->
<section class="photo photo-shade-left relative overflow-hidden rounded-xl">
    <img src="<?= campus_img('graduation') ?>" alt="" class="absolute inset-0">
    <?php if (is_placeholder_img('graduation')): ?><span class="placeholder-note">Illustration — replace with commencement photo</span><?php endif ?>
    <div class="relative z-[1] flex flex-wrap items-end gap-6 p-6 text-white sm:p-9">
        <?= initials_avatar($profile->first_name, $profile->last_name, 'h-20 w-20 text-2xl !ring-4 !ring-gold-400/70', $profile->photo_path ? site_url('media/photo/' . $profile->id) : null) ?>
        <div class="min-w-0 flex-1">
            <p class="eyebrow !text-gold-300"><?= esc($greet) ?></p>
            <h1 class="mt-1 font-serif text-3xl leading-tight font-semibold sm:text-[2.6rem]">Welcome back, <?= esc($profile->first_name) ?>.</h1>
            <p class="mt-2 text-brand-100"><?= esc($profile->program_name) ?></p>
            <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                <span class="inline-flex items-center gap-1.5 rounded-full border-[1.5px] border-gold-300/50 bg-gold-400/15 px-3 py-1 text-gold-200"><?= icon('school') ?>Class of <?= esc($profile->batch_year) ?></span>
                <?= status_badge($profile->verification_status) ?>
            </div>
        </div>
        <?php if ($next !== null): ?>
            <a href="<?= site_url($checks[$next][2]) ?>" class="btn-gold"><?= esc($checks[$next][4]) ?> <?= icon('arrow-right') ?></a>
        <?php endif ?>
    </div>
</section>

<!-- Service menus (portal pills) -->
<nav class="mt-5 flex flex-wrap gap-2" aria-label="Alumni services">
    <?php foreach ($menus as $label => $items): ?>
        <details data-menu class="relative">
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700"><?= esc($label) ?><?= icon('chevron-down', 'text-brand-300') ?></summary>
            <div class="absolute left-0 z-30 mt-2 w-64 rounded-xl border-[1.5px] border-sand bg-white p-1.5 shadow-[var(--shadow-pop)]" style="transform-origin: top left">
                <?php foreach ($items as [$url, $text, $ic]): ?>
                    <a href="<?= site_url($url) ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm hover:bg-cream"><?= icon($ic, 'text-lg text-gold-600') ?><?= esc($text) ?></a>
                <?php endforeach ?>
            </div>
        </details>
    <?php endforeach ?>
</nav>

<?php if ($profile->verification_status === 'pending'): ?>
    <div class="mt-5 flex items-start gap-3 rounded-xl border-[1.5px] border-[#efd9a8] bg-[#fbf1dc] p-4 text-sm text-[#6b4a12]"><?= icon('hourglass', 'mt-0.5 text-lg') ?><div><p class="font-semibold">Your account is waiting for verification.</p><p>The Alumni Office checks new accounts against the Registrar's records, usually within 2–3 working days. Meanwhile, complete your profile and career details.</p></div></div>
<?php elseif ($profile->verification_status === 'rejected'): ?>
    <div class="mt-5 flex items-start gap-3 rounded-xl border-[1.5px] border-[#efc9c4] bg-[#f8e7e5] p-4 text-sm text-[#7a2520]"><?= icon('alert-triangle', 'mt-0.5 text-lg') ?><div><p class="font-semibold">We couldn't verify your account.</p><p><?= esc($profile->rejection_reason ?: 'Please contact the Alumni Office.') ?></p></div></div>
<?php endif ?>

<!-- Getting started -->
<?php if ($done < count($checks)): ?>
<section class="mt-6 rounded-xl border-[1.5px] border-sand bg-white p-5 sm:p-6" aria-labelledby="steps-title">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><p class="eyebrow">Getting started</p><h2 id="steps-title" class="section-title mt-1">Your next steps</h2></div>
        <div class="flex items-center gap-3 text-sm text-[#566173]"><span><?= $done ?> of <?= count($checks) ?> done</span><span class="h-2 w-32 overflow-hidden rounded-full bg-cream-100"><span class="block h-full rounded-full bg-brand-500" style="width: <?= round($done / count($checks) * 100) ?>%"></span></span></div>
    </div>
    <ol class="mt-4 grid gap-2 md:grid-cols-5">
        <?php foreach ($checks as $i => [$label, $ok, $url, $why, $cta]): ?>
            <?php $isNext = $i === $next; $locked = $i === 2 && ! $verified; ?>
            <li class="flex flex-col rounded-lg border-[1.5px] p-3 <?= $isNext ? 'border-gold-300 bg-brand-50' : ($ok ? 'border-transparent bg-cream/70' : 'border-sand') ?>">
                <span class="grid h-7 w-7 place-items-center rounded-full text-xs font-bold <?= $ok ? 'bg-[#2f6b4f] text-white' : ($isNext ? 'bg-brand-500 text-white' : 'bg-cream-100 text-[#6b7585]') ?>"><?= $ok ? icon('check') : ($locked ? icon('lock') : $i + 1) ?></span>
                <p class="mt-2 text-sm font-semibold <?= $ok ? 'text-[#6b7585] line-through' : 'text-brand-900' ?>"><?= esc($label) ?></p>
                <?php if (! $ok): ?><p class="mt-1 flex-1 text-xs text-[#566173]"><?= esc($why) ?></p><?php endif ?>
                <?php if (! $ok && ! $locked): ?><a href="<?= site_url($url) ?>" class="go mt-2 !text-xs"><?= esc($cta) ?> <?= icon('arrow-right') ?></a><?php endif ?>
            </li>
        <?php endforeach ?>
    </ol>
</section>
<?php endif ?>

<!-- Widgets -->
<div class="mt-8 mb-4 flex items-end justify-between"><h2 class="section-title">My alumni services</h2></div>
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    <section class="widget">
        <div class="widget-head"><h3 class="widget-title">Career status</h3><?= icon('briefcase-2', 'text-xl text-gold-600') ?></div>
        <div class="widget-body">
            <?php if ($job): ?>
                <p class="text-xs font-semibold tracking-wide text-[#6b7585] uppercase"><?= esc(ui_label('employmentStatus', $job->employment_status)) ?></p>
                <p class="mt-1 font-serif text-xl font-semibold text-brand-900"><?= esc($job->position ?: ui_label('employmentStatus', $job->employment_status)) ?></p>
                <?php if ($job->employer_name): ?><p class="text-[#3a4455]"><?= esc($job->employer_name) ?></p><?php endif ?>
                <p class="mt-2 text-sm text-[#6b7585]">Since <?= esc(date('F Y', strtotime($job->start_date))) ?><?= $job->location_type === 'abroad' ? ' · ' . esc($job->country) : '' ?></p>
            <?php else: ?>
                <p class="text-[#4d5869]">You haven't told us what you're doing now. It takes a minute and helps the tracer study.</p>
            <?php endif ?>
        </div>
        <div class="widget-foot"><a href="<?= site_url($job ? 'alumni/career/jobs/' . $job->id . '/edit' : 'alumni/career/jobs/new') ?>" class="btn-primary btn-sm"><?= $job ? 'Update status' : 'Add status' ?></a><a href="<?= site_url('alumni/career') ?>" class="btn-secondary btn-sm">Career history</a></div>
    </section>

    <section class="widget">
        <div class="widget-head"><h3 class="widget-title">Graduate tracer study</h3><?= icon('clipboard-check', 'text-xl text-gold-600') ?></div>
        <div class="widget-body">
            <?php if ($openSurveys): $s = $openSurveys[0]; ?>
                <span class="badge-gold"><?= icon('clock') ?><?= $s->closes_at ? 'Closes ' . esc(date('M j', strtotime($s->closes_at))) : 'Open now' ?></span>
                <p class="mt-2 font-serif text-xl font-semibold text-brand-900"><?= esc($s->title) ?></p>
                <p class="mt-1 text-sm text-[#4d5869]">About five minutes. Your answers shape curriculum reviews and CHED accreditation.</p>
            <?php elseif (! $verified): ?>
                <p class="text-[#4d5869]">Tracer surveys open once your account is verified.</p>
            <?php else: ?>
                <p class="font-serif text-xl font-semibold text-brand-900">You're all caught up.</p><p class="mt-1 text-sm text-[#4d5869]">Thank you for answering — new surveys will appear here.</p>
            <?php endif ?>
        </div>
        <div class="widget-foot"><?php if ($openSurveys): ?><a href="<?= site_url('alumni/surveys/' . $openSurveys[0]->id) ?>" class="btn-gold btn-sm">Answer now</a><?php endif ?><a href="<?= site_url('alumni/surveys') ?>" class="btn-secondary btn-sm">All surveys</a></div>
    </section>

    <section class="widget">
        <div class="widget-head"><h3 class="widget-title">Upcoming events</h3><?= icon('calendar-event', 'text-xl text-gold-600') ?></div>
        <div class="widget-body space-y-3">
            <?php foreach ($events as $ev): ?>
                <a href="<?= site_url('alumni/events/' . $ev->id) ?>" class="group flex items-center gap-3">
                    <?= view('partials/date_tile', ['date' => $ev->starts_at]) ?>
                    <span class="min-w-0"><span class="block truncate text-sm font-semibold text-brand-900 group-hover:underline"><?= esc($ev->title) ?></span><span class="block truncate text-xs text-[#6b7585]"><?= esc($ev->venue) ?></span></span>
                </a>
            <?php endforeach ?>
            <?php if (! $events): ?><p class="text-[#4d5869]">New events will be announced soon.</p><?php endif ?>
        </div>
        <div class="widget-foot"><a href="<?= site_url('alumni/events') ?>" class="btn-primary btn-sm">RSVP to events</a></div>
    </section>

    <section class="widget">
        <div class="widget-head"><h3 class="widget-title">Document requests</h3><?= icon('file-certificate', 'text-xl text-gold-600') ?></div>
        <div class="widget-body">
            <?php if ($documents): ?>
                <ul class="space-y-3">
                    <?php foreach ($documents as $d): ?>
                        <li class="flex items-center justify-between gap-3 text-sm"><span class="text-[#1e2735]"><?= esc(\App\Controllers\Alumni\Documents::TYPES[$d->document_type][0]) ?></span><span class="badge-navy"><?= esc(\App\Controllers\Alumni\Documents::STATUS[$d->status]) ?></span></li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p class="text-[#4d5869]">Need an alumni certificate, good moral, or a copy of your records? Request it here.</p>
            <?php endif ?>
        </div>
        <div class="widget-foot"><a href="<?= site_url('alumni/documents') ?>" class="btn-primary btn-sm"><?= $documents ? 'Track requests' : 'Request a document' ?></a></div>
    </section>

    <section class="widget">
        <div class="widget-head"><h3 class="widget-title">From the community</h3><?= icon('messages', 'text-xl text-gold-600') ?></div>
        <div class="widget-body space-y-4">
            <?php foreach ($posts as $p): ?>
                <div class="flex gap-3">
                    <?= initials_avatar($p->first_name, $p->last_name, 'h-9 w-9 text-xs', $p->photo_path ? site_url('media/photo/' . $p->author_id) : null) ?>
                    <div class="min-w-0"><p class="text-sm"><span class="font-semibold text-brand-900"><?= esc("{$p->first_name} {$p->last_name}") ?></span> <span class="text-xs text-[#6b7585]">· <?= esc($p->batch_year) ?></span></p><p class="line-clamp-2 text-sm text-[#4d5869]"><?= esc($p->body) ?></p></div>
                </div>
            <?php endforeach ?>
            <?php if (! $posts): ?><p class="text-[#4d5869]">Be the first to share news with fellow alumni.</p><?php endif ?>
        </div>
        <div class="widget-foot"><a href="<?= site_url('alumni/community') ?>" class="btn-primary btn-sm">Open community</a></div>
    </section>

    <?php if ($story): ?>
        <a href="<?= site_url('stories/' . $story->slug) ?>" class="widget group">
            <div class="photo photo-shade h-36"><img src="<?= story_img($story->image_path, (int) $story->id) ?>" alt=""><span class="absolute top-3 left-3 z-[1] badge-gold"><?= icon('award') ?>Alumni spotlight</span></div>
            <div class="widget-body"><p class="font-serif text-lg leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($story->title) ?></p><p class="mt-1 line-clamp-2 text-sm text-[#4d5869]"><?= esc($story->excerpt) ?></p></div>
            <div class="widget-foot"><span class="go">Read the story <?= icon('arrow-right') ?></span></div>
        </a>
    <?php endif ?>
</div>

<!-- Batch highlight -->
<section class="pattern-navy mt-8 flex flex-wrap items-center gap-6 overflow-hidden rounded-xl p-6 text-white sm:p-8">
    <div class="grid h-20 w-20 shrink-0 place-items-center rounded-full border-2 border-gold-400/60 font-serif text-2xl font-semibold text-gold-300">'<?= esc(substr((string) $profile->batch_year, -2)) ?></div>
    <div class="min-w-0 flex-1">
        <p class="eyebrow !text-gold-300">Your batch</p>
        <p class="mt-1 font-serif text-2xl font-semibold">Class of <?= esc($profile->batch_year) ?></p>
        <p class="text-brand-100"><?= number_format($batch['count']) ?> verified classmates are on Northbridge<?= $batch['event'] ? ' · ' . $batch['going'] . ' going to ' . esc($batch['event']->title) : '' ?>.</p>
    </div>
    <a href="<?= site_url('alumni/directory?batch=' . $profile->batch_year) ?>" class="btn-gold">Find classmates <?= icon('arrow-right') ?></a>
</section>

<!-- From the Alumni Office (editorial) -->
<?php if ($announcements): $lead = $announcements[0]; ?>
<section class="mt-10">
    <div class="mb-5 flex items-end justify-between"><div><p class="eyebrow">From the Alumni Office</p><h2 class="section-title mt-1">News and announcements</h2></div><a href="<?= site_url('news') ?>" class="go">All news <?= icon('arrow-right') ?></a></div>
    <div class="grid gap-6 lg:grid-cols-[1.25fr_1fr]">
        <a href="<?= site_url('alumni/announcements/' . $lead->id) ?>" class="group overflow-hidden rounded-xl border-[1.5px] border-sand bg-white">
            <div class="photo h-52"><img src="<?= campus_img('reunion') ?>" alt=""></div>
            <div class="p-6">
                <p class="text-sm font-semibold text-gold-700"><?= $lead->is_pinned ? 'Featured · ' : '' ?><?= esc(date('F j, Y', strtotime($lead->published_at))) ?></p>
                <h3 class="mt-2 font-serif text-2xl leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($lead->title) ?></h3>
                <p class="mt-2 line-clamp-3 text-[#4d5869]"><?= esc($lead->body) ?></p>
            </div>
        </a>
        <div class="divide-y-[1.5px] divide-sand border-y-[1.5px] border-sand">
            <?php foreach (array_slice($announcements, 1) as $a): ?>
                <a href="<?= site_url('alumni/announcements/' . $a->id) ?>" class="group block py-4">
                    <p class="text-xs font-semibold text-gold-700"><?= esc(date('M j, Y', strtotime($a->published_at))) ?></p>
                    <p class="mt-1 font-serif text-lg leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($a->title) ?></p>
                    <p class="mt-1 line-clamp-2 text-sm text-[#4d5869]"><?= esc($a->body) ?></p>
                </a>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>
<?php endif ?>
<?= $this->endSection() ?>
