<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$o   = config('Alumni');
$r   = $record;
$url = $r ? "alumni/career/jobs/{$r->id}" : 'alumni/career/jobs';
?>
<a href="<?= site_url('alumni/career') ?>" class="text-sm text-brand-700 hover:underline">← Back to career</a>
<h2 class="mt-2 mb-6 text-2xl font-bold tracking-tight text-slate-900"><?= esc($title) ?></h2>

<form action="<?= site_url($url) ?>" method="post" class="max-w-3xl space-y-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
    <?= csrf_field() ?>

    <div class="grid gap-4 sm:grid-cols-2">
        <?= ui_select('employment_status', 'Status', $o->employmentStatus, $r->employment_status ?? null, true) ?>
        <?= ui_input('start_date', 'Since / start date', $r->start_date ?? null, ['type' => 'date', 'required' => true, 'max' => date('Y-m-d')]) ?>
    </div>

    <div id="work-fields" class="space-y-4">
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_input('employer_name', 'Employer / business name', $r->employer_name ?? null) ?>
            <?= ui_input('position', 'Position / job title', $r->position ?? null) ?>
            <?= ui_select('industry_id', 'Industry', $industries, $r->industry_id ?? null) ?>
            <?= ui_select('employment_type', 'Employment type', $o->employmentType, $r->employment_type ?? null) ?>
            <?= ui_select('job_level', 'Job level', $o->jobLevel, $r->job_level ?? null) ?>
            <?= ui_select('monthly_income_range', 'Monthly income (optional)', $o->incomeRange, $r->monthly_income_range ?? null, false, 'Prefer not to say') ?>
            <?= ui_select('is_course_related', 'Is this job related to your course?', ['1' => 'Yes', '0' => 'No'], isset($r->is_course_related) ? (string) $r->is_course_related : null) ?>
            <?= ui_select('location_type', 'Where is this job?', $o->locationType, $r->location_type ?? null) ?>
            <?= ui_input('city', 'City', $r->city ?? null, ['placeholder' => 'e.g. Clark, Mabalacat']) ?>
            <?= ui_input('country', 'Country (if abroad)', ($r->location_type ?? null) === 'abroad' ? $r->country : null, ['placeholder' => 'e.g. Singapore']) ?>
        </div>
        <?php if ($isFirstJob || ($r && $r->months_to_first_job !== null)): ?>
            <?= ui_input('months_to_first_job', 'How many months after graduation did you get your first job?', $r->months_to_first_job ?? null, ['type' => 'number', 'min' => 0, 'max' => 120, 'inputmode' => 'numeric'], 'Only for your first job after graduating. Used in the tracer study.', 'sm:w-1/2') ?>
        <?php endif ?>
    </div>

    <div class="grid items-end gap-4 sm:grid-cols-2">
        <?= ui_checkbox('is_current', 'This is my current status', (bool) ($r->is_current ?? true)) ?>
        <div id="end-date"><?= ui_input('end_date', 'End date', $r->end_date ?? null, ['type' => 'date', 'max' => date('Y-m-d')]) ?></div>
    </div>

    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
        <a href="<?= site_url('alumni/career') ?>" class="rounded-lg px-4 py-2.5 text-sm hover:bg-slate-100">Cancel</a>
        <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 font-medium text-white hover:bg-brand-700">Save</button>
    </div>
</form>

<script>
(() => {
    const working = <?= json_encode($o->workingStatuses) ?>;
    const status = document.getElementById('f-employment_status');
    const work = document.getElementById('work-fields');
    const current = document.querySelector('input[type=checkbox][name=is_current]');
    const end = document.getElementById('end-date');
    const sync = () => {
        const isWork = working.includes(status.value);
        work.hidden = !isWork;
        ['employer_name', 'position', 'industry_id', 'employment_type', 'job_level', 'is_course_related', 'location_type']
            .forEach(n => { const el = document.getElementById('f-' + n); if (el) el.required = isWork; });
        end.hidden = current.checked;
    };
    status.addEventListener('change', sync);
    current.addEventListener('change', sync);
    sync();
})();
</script>
<?= $this->endSection() ?>
