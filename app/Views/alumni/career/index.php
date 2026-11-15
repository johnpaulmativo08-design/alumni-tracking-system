<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$btn  = 'inline-flex items-center gap-1 rounded-lg bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700';
$del  = static fn (string $url, string $what) => '<form action="' . site_url($url) . '" method="post" onsubmit="return confirm(\'Remove this ' . esc($what, 'js') . '?\')">' . csrf_field()
    . '<button class="rounded-lg px-2 py-1 text-sm text-red-600 hover:bg-red-50">Remove</button></form>';
$edit = static fn (string $url) => '<a href="' . site_url($url) . '" class="rounded-lg px-2 py-1 text-sm text-brand-700 hover:bg-brand-50">Edit</a>';
$fmt  = static fn (?string $d) => $d ? date('M Y', strtotime($d)) : null;
?>
<div class="mb-6">
    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Career</h2>
    <p class="text-sm text-slate-500">Your answers here feed the graduate tracer study. Keep your current status up to date.</p>
</div>

<section class="mb-8">
    <div class="mb-3 flex items-center justify-between">
        <h3 class="text-lg font-semibold">Employment history</h3>
        <a href="<?= site_url('alumni/career/jobs/new') ?>" class="<?= $btn ?>">+ Add</a>
    </div>
    <?php if (! $jobs): ?>
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">
            No records yet. Add your first job — or your current status if you're studying or looking for work.
        </div>
    <?php else: ?>
        <ol class="space-y-3">
            <?php foreach ($jobs as $j): ?>
                <?php $working = in_array($j->employment_status, config('Alumni')->workingStatuses, true); ?>
                <li class="rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold"><?= esc($working ? $j->position : ui_label('employmentStatus', $j->employment_status)) ?></p>
                                <?php if ($j->is_current): ?><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Current</span><?php endif ?>
                            </div>
                            <?php if ($working): ?>
                                <p class="text-sm text-slate-600"><?= esc($j->employer_name) ?> · <?= esc($j->industry) ?></p>
                                <p class="text-sm text-slate-500">
                                    <?= esc(ui_label('employmentType', $j->employment_type)) ?> · <?= esc(ui_label('jobLevel', $j->job_level)) ?>
                                    · <?= esc($j->location_type === 'abroad' ? $j->country : ($j->city ?: 'Philippines')) ?>
                                    <?= $j->is_course_related ? '· Related to course' : '· Not related to course' ?>
                                </p>
                            <?php endif ?>
                            <p class="mt-1 text-xs text-slate-400"><?= esc($fmt($j->start_date)) ?> – <?= esc($j->is_current ? 'Present' : ($fmt($j->end_date) ?? '—')) ?></p>
                        </div>
                        <div class="flex items-center gap-1"><?= $edit("alumni/career/jobs/{$j->id}/edit") ?><?= $del("alumni/career/jobs/{$j->id}/delete", 'record') ?></div>
                    </div>
                </li>
            <?php endforeach ?>
        </ol>
    <?php endif ?>
</section>

<div class="grid gap-8 lg:grid-cols-2">
    <section>
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-lg font-semibold">Further studies</h3>
            <a href="<?= site_url('alumni/career/education/new') ?>" class="<?= $btn ?>">+ Add</a>
        </div>
        <?php if (! $education): ?>
            <p class="rounded-xl border border-dashed border-slate-300 bg-white p-5 text-center text-sm text-slate-500">Master's, law, medicine, TESDA courses…</p>
        <?php endif ?>
        <ul class="space-y-3">
            <?php foreach ($education as $e): ?>
                <li class="flex items-start justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4">
                    <div>
                        <p class="font-semibold"><?= esc($e->degree) ?></p>
                        <p class="text-sm text-slate-600"><?= esc($e->school) ?><?= $e->field ? ' · ' . esc($e->field) : '' ?></p>
                        <p class="text-xs text-slate-400"><?= esc($e->start_year ?? '—') ?> – <?= esc($e->end_year ?? 'ongoing') ?></p>
                    </div>
                    <div class="flex items-center gap-1"><?= $edit("alumni/career/education/{$e->id}/edit") ?><?= $del("alumni/career/education/{$e->id}/delete", 'study') ?></div>
                </li>
            <?php endforeach ?>
        </ul>
    </section>

    <section>
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-lg font-semibold">Eligibilities and licenses</h3>
            <a href="<?= site_url('alumni/career/eligibility/new') ?>" class="<?= $btn ?>">+ Add</a>
        </div>
        <?php if (! $eligibility): ?>
            <p class="rounded-xl border border-dashed border-slate-300 bg-white p-5 text-center text-sm text-slate-500">Board exams, Civil Service, TESDA NC…</p>
        <?php endif ?>
        <ul class="space-y-3">
            <?php foreach ($eligibility as $e): ?>
                <li class="flex items-start justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4">
                    <div>
                        <p class="font-semibold"><?= esc($e->name) ?></p>
                        <p class="text-sm text-slate-500"><?= $e->date_passed ? 'Passed ' . esc(date('M j, Y', strtotime($e->date_passed))) : '' ?><?= $e->rating !== null ? ' · Rating ' . esc(rtrim(rtrim($e->rating, '0'), '.')) . '%' : '' ?></p>
                    </div>
                    <div class="flex items-center gap-1"><?= $edit("alumni/career/eligibility/{$e->id}/edit") ?><?= $del("alumni/career/eligibility/{$e->id}/delete", 'eligibility') ?></div>
                </li>
            <?php endforeach ?>
        </ul>
    </section>
</div>
<?= $this->endSection() ?>
