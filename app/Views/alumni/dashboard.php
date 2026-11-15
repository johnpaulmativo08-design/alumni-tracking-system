<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php if (! $profile): ?>
    <?= empty_state('user-question', 'Your alumni profile isn\'t set up yet', 'Please contact the Alumni Office so they can link your account to the Registrar\'s records.') ?>
<?php else: ?>
<?php
$checks = [
    ['Contact number', (bool) $profile->contact_no, 'alumni/profile'],
    ['Photo', (bool) $profile->photo_path, 'alumni/profile'],
    ['Current status', (bool) $job, 'alumni/career/jobs/new'],
    ['Tracer survey', ($pendingSurveys ?? 0) === 0, 'alumni/surveys'],
];
$done = count(array_filter($checks, static fn ($c) => $c[1]));
$pct  = (int) round($done / count($checks) * 100);
?>
<section class="relative overflow-hidden rounded-3xl bg-brand-800 p-6 text-white sm:p-8">
    <div class="absolute -top-20 -right-16 h-64 w-64 rounded-full bg-gold-500/15"></div>
    <div class="relative flex flex-wrap items-center gap-5">
        <?= initials_avatar($profile->first_name, $profile->last_name, 'h-16 w-16 text-xl', $profile->photo_path ? site_url('media/photo/' . $profile->id) : null) ?>
        <div class="min-w-0 flex-1">
            <p class="text-sm text-gold-300">Mabuhay,</p>
            <h2 class="font-serif text-3xl font-semibold"><?= esc($profile->first_name) ?> <?= esc($profile->last_name) ?></h2>
            <p class="mt-1 text-sm text-brand-100"><?= esc($profile->program_name) ?> · Batch <?= esc($profile->batch_year) ?></p>
        </div>
        <div><?= status_badge($profile->verification_status) ?></div>
    </div>
    <div class="relative mt-6">
        <div class="flex items-center justify-between text-sm"><span class="text-brand-100">Profile <?= $pct ?>% complete</span><span class="text-brand-200"><?= $done ?>/<?= count($checks) ?></span></div>
        <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/15"><div class="h-full rounded-full bg-gold-400" style="width: <?= $pct ?>%"></div></div>
        <?php if ($done < count($checks)): ?>
            <div class="mt-3 flex flex-wrap gap-2">
                <?php foreach ($checks as [$label, $ok, $url]): if ($ok) continue; ?>
                    <a href="<?= site_url($url) ?>" class="inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1 text-xs hover:bg-white/20"><?= icon('plus') ?><?= esc($label) ?></a>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>
</section>

<?php if ($profile->verification_status === 'pending'): ?>
    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        <?= icon('hourglass', 'mt-0.5 text-lg') ?>
        <div><p class="font-medium">Your account is waiting for verification.</p><p>The Alumni Office checks new accounts against the Registrar's records, usually within 2–3 working days. Meanwhile, you can complete your profile and career details.</p></div>
    </div>
<?php elseif ($profile->verification_status === 'rejected'): ?>
    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
        <?= icon('alert-triangle', 'mt-0.5 text-lg') ?>
        <div><p class="font-medium">We couldn't verify your account.</p><p><?= esc($profile->rejection_reason ?: 'Please contact the Alumni Office.') ?></p></div>
    </div>
<?php endif ?>

<div class="mt-6 grid gap-5 lg:grid-cols-3">
    <section class="card-pad">
        <div class="flex items-center justify-between"><h3 class="section-title">Current status</h3><a href="<?= site_url('alumni/career') ?>" class="btn-ghost btn-sm">Career <?= icon('arrow-right') ?></a></div>
        <?php if ($job): ?>
            <div class="mt-4 flex items-start gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700"><?= icon(in_array($job->employment_status, ['employed', 'self_employed'], true) ? 'briefcase' : 'compass', 'text-xl') ?></span>
                <div>
                    <p class="font-semibold text-brand-900"><?= esc($job->position ?: ui_label('employmentStatus', $job->employment_status)) ?></p>
                    <?php if ($job->employer_name): ?><p class="text-sm text-stone-600"><?= esc($job->employer_name) ?></p><?php endif ?>
                    <p class="mt-1 text-xs text-stone-500">Since <?= esc(date('F Y', strtotime($job->start_date))) ?></p>
                </div>
            </div>
            <a href="<?= site_url('alumni/career/jobs/' . $job->id . '/edit') ?>" class="btn-secondary btn-sm mt-4">Still accurate? Update</a>
        <?php else: ?>
            <div class="mt-4"><?= empty_state('briefcase-off', 'Nothing recorded yet', 'Tell us what you\'re up to — working, studying, or looking.', '<a href="' . site_url('alumni/career/jobs/new') . '" class="btn-primary btn-sm">Add your status</a>') ?></div>
        <?php endif ?>
    </section>

    <section class="card-pad">
        <div class="flex items-center justify-between"><h3 class="section-title">Surveys</h3><a href="<?= site_url('alumni/surveys') ?>" class="btn-ghost btn-sm">All <?= icon('arrow-right') ?></a></div>
        <?php if (! empty($openSurveys)): ?>
            <ul class="mt-4 space-y-3">
                <?php foreach ($openSurveys as $s): ?>
                    <li class="rounded-xl border border-gold-200 bg-gold-50 p-3">
                        <p class="text-sm font-medium text-brand-900"><?= esc($s->title) ?></p>
                        <p class="text-xs text-stone-600"><?= $s->closes_at ? 'Closes ' . esc(date('M j', strtotime($s->closes_at))) : 'Open now' ?></p>
                        <a href="<?= site_url('alumni/surveys/' . $s->id) ?>" class="btn-gold btn-sm mt-2">Answer now</a>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php else: ?>
            <div class="mt-4"><?= empty_state('clipboard-check', 'You\'re all set', 'No surveys are waiting for you.') ?></div>
        <?php endif ?>
    </section>

    <section class="card-pad">
        <div class="flex items-center justify-between"><h3 class="section-title">Upcoming events</h3><a href="<?= site_url('alumni/events') ?>" class="btn-ghost btn-sm">All <?= icon('arrow-right') ?></a></div>
        <?php if (! empty($events)): ?>
            <ul class="mt-4 space-y-3">
                <?php foreach ($events as $ev): ?>
                    <li><a href="<?= site_url('alumni/events/' . $ev->id) ?>" class="flex items-center gap-3 rounded-xl p-1 hover:bg-cream">
                        <span class="grid w-12 shrink-0 rounded-xl bg-brand-800 py-1.5 text-center leading-tight text-white"><span class="text-[10px] text-gold-300 uppercase"><?= date('M', strtotime($ev->starts_at)) ?></span><span class="font-serif text-lg font-semibold"><?= date('j', strtotime($ev->starts_at)) ?></span></span>
                        <span class="min-w-0"><span class="block truncate text-sm font-medium"><?= esc($ev->title) ?></span><span class="block truncate text-xs text-stone-500"><?= esc($ev->venue) ?></span></span>
                    </a></li>
                <?php endforeach ?>
            </ul>
        <?php else: ?>
            <div class="mt-4"><?= empty_state('calendar', 'No events yet', 'Reunions and career talks will show up here.') ?></div>
        <?php endif ?>
    </section>
</div>

<?php if (! empty($announcements)): ?>
    <section class="mt-6">
        <h3 class="section-title mb-3">From the Alumni Office</h3>
        <div class="grid gap-4 md:grid-cols-2">
            <?php foreach ($announcements as $a): ?>
                <article class="card-pad">
                    <div class="flex items-center gap-2 text-xs text-stone-500"><?= $a->is_pinned ? '<span class="badge-gold">' . icon('pin') . 'Pinned</span>' : '' ?><?= esc(date('M j, Y', strtotime($a->published_at))) ?></div>
                    <h4 class="mt-2 font-serif text-lg font-semibold text-brand-900"><?= esc($a->title) ?></h4>
                    <p class="mt-1 line-clamp-3 text-sm text-stone-600"><?= esc($a->body) ?></p>
                </article>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>
<?php endif ?>
<?= $this->endSection() ?>
