<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$r   = $record;
$url = 'alumni/career/' . $type . ($r ? "/{$r->id}" : '');
?>
<a href="<?= site_url('alumni/career') ?>" class="text-sm text-brand-700 hover:underline">← Back to career</a>
<h2 class="mt-2 mb-6 text-2xl font-bold tracking-tight text-slate-900"><?= esc(ucfirst($title)) ?></h2>

<form action="<?= site_url($url) ?>" method="post" class="max-w-2xl space-y-4 rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
    <?= csrf_field() ?>
    <?php if ($type === 'education'): ?>
        <?= ui_input('degree', 'Degree / program', $r->degree ?? null, ['required' => true, 'placeholder' => 'e.g. Master in Information Technology']) ?>
        <?= ui_input('school', 'School', $r->school ?? null, ['required' => true]) ?>
        <?= ui_input('field', 'Field / specialization (optional)', $r->field ?? null) ?>
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_input('start_year', 'Start year', $r->start_year ?? null, ['type' => 'number', 'min' => 1950, 'max' => date('Y') + 6, 'inputmode' => 'numeric']) ?>
            <?= ui_input('end_year', 'End year', $r->end_year ?? null, ['type' => 'number', 'min' => 1950, 'max' => date('Y') + 6, 'inputmode' => 'numeric'], 'Leave blank if ongoing.') ?>
        </div>
    <?php else: ?>
        <?= ui_input('name', 'Exam / eligibility', $r->name ?? null, ['required' => true, 'list' => 'elig-list', 'placeholder' => 'e.g. Civil Service Professional']) ?>
        <datalist id="elig-list">
            <?php foreach (['Civil Service Professional', 'Civil Service Sub-Professional', 'Licensure Examination for Teachers (LET)', 'Certified Public Accountant (CPA)',
                'Nurse Licensure Examination', 'Civil Engineer Licensure', 'Registered Electrical Engineer', 'Criminologist Licensure', 'Psychometrician Licensure', 'TESDA National Certificate II'] as $e): ?>
                <option value="<?= esc($e, 'attr') ?>"></option>
            <?php endforeach ?>
        </datalist>
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_input('date_passed', 'Date passed', $r->date_passed ?? null, ['type' => 'date', 'max' => date('Y-m-d')]) ?>
            <?= ui_input('rating', 'Rating % (optional)', $r->rating ?? null, ['type' => 'number', 'step' => '0.01', 'min' => 0, 'max' => 100, 'inputmode' => 'decimal']) ?>
        </div>
    <?php endif ?>
    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
        <a href="<?= site_url('alumni/career') ?>" class="rounded-lg px-4 py-2.5 text-sm hover:bg-slate-100">Cancel</a>
        <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 font-medium text-white hover:bg-brand-700">Save</button>
    </div>
</form>
<?= $this->endSection() ?>
