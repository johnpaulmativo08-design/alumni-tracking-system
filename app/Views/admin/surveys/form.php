<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $s = $survey; ?>
<a href="<?= site_url($s ? 'admin/surveys/' . $s->id : 'admin/surveys') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Back</a>
<form method="post" action="<?= site_url($s ? "admin/surveys/{$s->id}/edit" : 'admin/surveys/new') ?>" class="grid max-w-4xl gap-6 lg:grid-cols-3">
    <?= csrf_field() ?>
    <section class="card-pad space-y-4 lg:col-span-2">
        <h3 class="section-title">Details</h3>
        <?= ui_input('title', 'Title', $s->title ?? 'Graduate Tracer Study ' . date('Y'), ['required' => true]) ?>
        <?= ui_input('description', 'Introduction shown to alumni', $s->description ?? 'Help Northbridge improve its programs. Your answers are confidential and reported only in totals.', ['type' => 'textarea', 'rows' => 3]) ?>
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_input('opens_at', 'Opens on', isset($s->opens_at) ? substr($s->opens_at, 0, 10) : date('Y-m-d'), ['type' => 'date']) ?>
            <?= ui_input('closes_at', 'Closes on', isset($s->closes_at) ? substr($s->closes_at, 0, 10) : null, ['type' => 'date'], 'Leave blank to keep it open.') ?>
        </div>
        <?php if (! $s): ?>
            <fieldset class="rounded-xl border-[1.5px] border-sand bg-cream p-4">
                <legend class="px-1 text-sm font-medium">Start with</legend>
                <label class="mt-1 flex items-start gap-3 text-sm"><input type="radio" name="use_template" value="ched" checked class="mt-1 accent-brand-800"><span><span class="font-medium">CHED Graduate Tracer Study template</span><span class="block text-xs text-stone-500">18 questions on education, training, employment and curriculum feedback.</span></span></label>
                <label class="mt-3 flex items-start gap-3 text-sm"><input type="radio" name="use_template" value="blank" class="mt-1 accent-brand-800"><span><span class="font-medium">Blank survey</span><span class="block text-xs text-stone-500">Add your own questions.</span></span></label>
            </fieldset>
        <?php endif ?>
    </section>
    <aside class="space-y-6">
        <section class="card-pad space-y-4">
            <h3 class="section-title">Status</h3>
            <?= ui_select('status', 'Status', ['draft' => 'Draft (hidden)', 'open' => 'Open for answers', 'closed' => 'Closed'], $s->status ?? 'draft', true, null) ?>
            <?= ui_checkbox('is_ched_tracer', 'Counts as the CHED tracer study', (bool) ($s->is_ched_tracer ?? ! $s), 'Used by the CHED employability report.') ?>
        </section>
        <section class="card-pad space-y-4">
            <h3 class="section-title">Who should answer</h3>
            <div class="grid grid-cols-2 gap-3">
                <?= ui_input('target_batch_from', 'From batch', $s->target_batch_from ?? null, ['type' => 'number', 'min' => 1950, 'max' => date('Y'), 'placeholder' => '2018']) ?>
                <?= ui_input('target_batch_to', 'To batch', $s->target_batch_to ?? null, ['type' => 'number', 'min' => 1950, 'max' => date('Y'), 'placeholder' => date('Y')]) ?>
            </div>
            <?= ui_select('target_program_id', 'Program', $programs, $s->target_program_id ?? null, false, 'All programs') ?>
            <p class="text-xs text-stone-500">Only verified alumni in this group see the survey.</p>
        </section>
        <button class="btn-primary w-full py-3"><?= icon('device-floppy') ?><?= $s ? 'Save settings' : 'Create survey' ?></button>
    </aside>
</form>
<?= $this->endSection() ?>
