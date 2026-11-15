<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="mb-6 flex flex-wrap items-end justify-between gap-2">
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Good day, <?= esc(auth()->user()->username ?? auth()->user()->email) ?></h2>
        <p class="text-sm text-slate-500">Showing: <?= esc($scopeLabel) ?></p>
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($stats as [$label, $value, $hint]): ?>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500"><?= esc($label) ?></p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900"><?= esc($value) ?></p>
            <p class="mt-1 text-xs text-slate-400"><?= esc($hint) ?></p>
        </div>
    <?php endforeach ?>
</div>

<div class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">
    Charts for employment by program and batch arrive with the Reports module (Phase 6). Menu items marked “Soon” are built in the next phases.
</div>
<?= $this->endSection() ?>
