<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $tags = array_filter(explode(',', (string) ($j->program_tags ?? ''))); $old = (array) (old('program_tags') ?? $tags); ?>
<a href="<?= site_url('admin/job-posts') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>My job posts</a>
<p class="mb-6 flex items-center gap-2 text-sm text-[#566173]"><?= icon($publishes ? 'broadcast' : 'clock', 'text-gold-600') ?><?= $publishes ? 'As an admin, your post goes live on the job board right away.' : 'Your post goes to the Alumni Office for a quick review before it goes live' . ($j ? '. Editing sends it back for review' : '') . '.' ?></p>
<form method="post" action="<?= site_url($j ? "admin/job-posts/{$j->id}/edit" : 'admin/job-posts/new') ?>" class="grid max-w-5xl gap-6 lg:grid-cols-3">
    <?= csrf_field() ?>
    <section class="card-pad space-y-4 lg:col-span-2">
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_input('title', 'Job title', $j->title ?? null, ['required' => true, 'placeholder' => 'Junior Web Developer']) ?>
            <?= ui_input('company', 'Company', $j->company ?? null, ['required' => true]) ?>
        </div>
        <?= ui_input('description', 'About the role', $j->description ?? null, ['type' => 'textarea', 'rows' => 9, 'required' => true, 'placeholder' => 'Responsibilities, qualifications, salary range, benefits…']) ?>
        <fieldset>
            <legend class="label">Good fit for graduates of</legend>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($programs as $code): ?>
                    <label class="cursor-pointer"><input type="checkbox" name="program_tags[]" value="<?= esc($code, 'attr') ?>" <?= in_array($code, $old, true) ? 'checked' : '' ?> class="peer sr-only"><span class="badge-gray peer-checked:!bg-brand-800 peer-checked:!text-white peer-checked:!ring-brand-800 peer-focus-visible:ring-2"><?= esc($code) ?></span></label>
                <?php endforeach ?>
            </div>
        </fieldset>
    </section>
    <aside class="space-y-6">
        <section class="card-pad space-y-4">
            <?= ui_input('location', 'Location', $j->location ?? null, ['required' => true, 'placeholder' => 'Clark Freeport Zone']) ?>
            <?= ui_select('employment_type', 'Type', \App\Controllers\Alumni\Jobs::TYPES, $j->employment_type ?? 'full_time', true, null) ?>
            <?= ui_select('industry_id', 'Industry', $industries, $j->industry_id ?? null, false, 'Choose…') ?>
            <?= ui_input('apply_url', 'Apply link', $j->apply_url ?? null, ['type' => 'url', 'placeholder' => 'https://']) ?>
            <?= ui_input('apply_email', 'Or apply by email', $j->apply_email ?? null, ['type' => 'email']) ?>
            <?= ui_input('expires_at', 'Show until', $j->expires_at ?? date('Y-m-d', strtotime('+45 days')), ['type' => 'date', 'min' => date('Y-m-d')]) ?>
        </section>
        <button class="btn-primary w-full py-3"><?= icon($publishes ? 'broadcast' : 'send') ?><?= $publishes ? 'Publish job' : 'Send for review' ?></button>
    </aside>
</form>
<?= $this->endSection() ?>
