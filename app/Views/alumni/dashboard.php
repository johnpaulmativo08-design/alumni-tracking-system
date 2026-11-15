<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$labels = [
    'employed' => 'Employed', 'self_employed' => 'Self-employed', 'unemployed' => 'Looking for work',
    'further_studies' => 'Further studies', 'not_seeking' => 'Not seeking work',
];
$badge = [
    'verified' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-700', 'rejected' => 'bg-red-50 text-red-700',
];
?>
<h2 class="text-2xl font-bold tracking-tight text-slate-900">Hi, <?= esc($profile->first_name ?? auth()->user()->username) ?></h2>
<p class="text-sm text-slate-500">Welcome to the Northbridge alumni portal.</p>

<?php if (! $profile): ?>
    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
        Your alumni profile isn't set up yet. Profile setup with your student number arrives in the next update.
    </div>
<?php else: ?>
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <section class="rounded-xl border border-slate-200 bg-white p-5 md:col-span-2">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm text-slate-500">Profile</p>
                    <p class="mt-1 text-lg font-semibold"><?= esc("{$profile->first_name} {$profile->last_name}") ?></p>
                    <p class="text-sm text-slate-600"><?= esc($profile->program_name) ?></p>
                    <p class="text-sm text-slate-500">Batch <?= esc($profile->batch_year) ?> · Student no. <?= esc($profile->student_no) ?></p>
                </div>
                <span class="rounded-full px-2.5 py-1 text-xs font-medium <?= $badge[$profile->verification_status] ?? '' ?>"><?= esc(ucfirst($profile->verification_status)) ?></span>
            </div>
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Current status</p>
            <?php if ($job): ?>
                <p class="mt-1 font-semibold"><?= esc($labels[$job->employment_status] ?? $job->employment_status) ?></p>
                <p class="text-sm text-slate-600"><?= esc($job->position) ?></p>
                <p class="text-sm text-slate-500"><?= esc($job->employer_name) ?></p>
            <?php else: ?>
                <p class="mt-1 text-sm text-slate-600">No current job recorded yet.</p>
            <?php endif ?>
        </section>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
