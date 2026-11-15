<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php $types = \App\Controllers\Alumni\Jobs::TYPES; ?>
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div><p class="eyebrow">Opportunities from alumni</p><h2 class="page-title mt-1">Job board</h2></div>
    <div class="flex gap-2">
        <a href="<?= site_url('alumni/jobs/mine') ?>" class="btn-secondary"><?= icon('list') ?>My posts</a>
        <a href="<?= site_url('alumni/jobs/new') ?>" class="btn-primary"><?= icon('plus') ?>Post a job</a>
    </div>
</div>

<form method="get" class="card mb-5 flex flex-wrap items-end gap-2 p-3">
    <div class="relative min-w-52 flex-1">
        <?= icon('search', 'absolute top-1/2 left-3 -translate-y-1/2 text-stone-400') ?>
        <input type="search" name="q" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Title, company or city" class="input !pl-9" aria-label="Search jobs">
    </div>
    <select name="industry" class="input w-auto" aria-label="Industry"><option value="">All industries</option><?php foreach ($industries as $id => $n): ?><option value="<?= $id ?>" <?= $filters['industry'] === $id ? 'selected' : '' ?>><?= esc($n) ?></option><?php endforeach ?></select>
    <select name="type" class="input w-auto" aria-label="Type"><option value="">Any type</option><?php foreach ($types as $k => $n): ?><option value="<?= $k ?>" <?= $filters['type'] === $k ? 'selected' : '' ?>><?= esc($n) ?></option><?php endforeach ?></select>
    <label class="flex items-center gap-2 px-2 text-sm"><input type="checkbox" name="for" value="me" <?= $filters['mine'] ? 'checked' : '' ?> class="h-4 w-4 accent-brand-800">For <?= esc($profile->program_code) ?></label>
    <button class="btn-primary"><?= icon('filter') ?>Filter</button>
</form>

<?php if (! $rows): ?>
    <?= empty_state('briefcase-off', 'No openings match', 'Try other filters, or share an opening at your company.', '<a href="' . site_url('alumni/jobs/new') . '" class="btn-primary">Post a job</a>') ?>
<?php else: ?>
    <div class="grid gap-4 md:grid-cols-2">
        <?php foreach ($rows as $j): ?>
            <a href="<?= site_url('alumni/jobs/' . $j->id) ?>" class="card group flex gap-4 p-5 hover:border-brand-200">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-800 font-serif text-lg font-semibold text-gold-300"><?= esc(mb_strtoupper(mb_substr($j->company, 0, 1))) ?></span>
                <div class="min-w-0 flex-1">
                    <p class="font-serif text-lg font-semibold text-brand-900 group-hover:underline"><?= esc($j->title) ?></p>
                    <p class="text-sm text-stone-600"><?= esc($j->company) ?></p>
                    <div class="mt-2 flex flex-wrap gap-1.5 text-xs">
                        <span class="badge-navy"><?= icon('map-pin') ?><?= esc($j->location) ?></span>
                        <span class="badge-gray"><?= esc($types[$j->employment_type]) ?></span>
                        <?php if ($j->industry): ?><span class="badge-gray"><?= esc($j->industry) ?></span><?php endif ?>
                    </div>
                    <p class="mt-2 text-xs text-stone-400">Posted <?= esc(time_ago($j->created_at)) ?><?= $j->expires_at ? ' · until ' . esc(date('M j', strtotime($j->expires_at))) : '' ?></p>
                </div>
            </a>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
