<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<div class="mb-6"><p class="eyebrow">Find your people</p><h2 class="page-title mt-1">Alumni directory</h2></div>
<?php if ($locked): ?>
    <?= empty_state('lock', 'The directory opens after verification', 'To protect everyone\'s privacy, only verified alumni can browse the directory.') ?>
<?php else: ?>
    <form method="get" class="card mb-5 flex flex-wrap items-end gap-2 p-3">
        <div class="relative min-w-52 flex-1">
            <?= icon('search', 'absolute top-1/2 left-3 -translate-y-1/2 text-stone-400') ?>
            <input type="search" name="q" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Name, company or job title" class="input !pl-9" aria-label="Search alumni">
        </div>
        <select name="program" class="input w-auto" aria-label="Program"><option value="">All programs</option><?php foreach ($programs as $id => $c): ?><option value="<?= $id ?>" <?= $filters['program'] === (int) $id ? 'selected' : '' ?>><?= esc($c) ?></option><?php endforeach ?></select>
        <select name="batch" class="input w-auto" aria-label="Batch"><option value="">All batches</option><?php foreach (range((int) date('Y'), 2018) as $y): ?><option value="<?= $y ?>" <?= $filters['batch'] === $y ? 'selected' : '' ?>><?= $y ?></option><?php endforeach ?></select>
        <select name="industry" class="input w-auto" aria-label="Industry"><option value="">Any industry</option><?php foreach ($industries as $id => $n): ?><option value="<?= $id ?>" <?= $filters['industry'] === (int) $id ? 'selected' : '' ?>><?= esc($n) ?></option><?php endforeach ?></select>
        <button class="btn-primary"><?= icon('filter') ?>Find</button>
    </form>
    <div class="mb-3 flex items-center justify-between text-sm text-stone-500">
        <span><?= number_format($total) ?> alumni</span>
        <a href="<?= site_url('alumni/directory?batch=' . $me->batch_year . '&program=' . $me->program_id) ?>" class="font-medium text-brand-700 hover:underline">My batchmates</a>
    </div>
    <?php if (! $rows): ?>
        <?= empty_state('users', 'No one matches', 'Try a different name or clear the filters.') ?>
    <?php else: ?>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($rows as $r): ?>
                <a href="<?= site_url('alumni/directory/' . $r->id) ?>" class="card flex items-center gap-3 p-4 hover:border-brand-200">
                    <?= initials_avatar($r->first_name, $r->last_name, 'h-12 w-12 text-sm', $r->photo_path ? site_url('media/photo/' . $r->id) : null) ?>
                    <div class="min-w-0">
                        <p class="truncate font-medium text-brand-900"><?= esc("{$r->first_name} {$r->last_name}") ?></p>
                        <p class="text-xs text-stone-500"><?= esc($r->program) ?> · Batch <?= esc($r->batch_year) ?></p>
                        <?php if ($r->position): ?><p class="truncate text-xs text-stone-600"><?= esc($r->position) ?> · <?= esc($r->employer_name) ?><?= $r->location_type === 'abroad' ? ' · ' . esc($r->country) : '' ?></p><?php endif ?>
                    </div>
                </a>
            <?php endforeach ?>
        </div>
        <?= view('partials/pager', ['page' => $page, 'pages' => $pages, 'total' => $total]) ?>
    <?php endif ?>
<?php endif ?>
<?= $this->endSection() ?>
