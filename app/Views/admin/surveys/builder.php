<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url("admin/surveys/{$survey->id}/edit") ?>" class="btn-secondary btn-sm"><?= icon('settings') ?>Settings</a>
<a href="<?= site_url("admin/surveys/{$survey->id}/results") ?>" class="btn-primary btn-sm"><?= icon('chart-pie') ?>Results</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$types = ['single' => 'One choice', 'multiple' => 'Several choices', 'text' => 'Written answer', 'scale' => 'Rating 1–5', 'date' => 'Date'];
$typeIcon = ['single' => 'circle-dot', 'multiple' => 'checkbox', 'text' => 'align-left', 'scale' => 'star', 'date' => 'calendar'];
$section = null;
?>
<div class="mb-5 flex flex-wrap items-center gap-2">
    <a href="<?= site_url('admin/surveys') ?>" class="btn-ghost btn-sm"><?= icon('arrow-left') ?>All surveys</a>
    <?= status_badge($survey->status) ?>
    <span class="text-sm text-stone-500"><?= count($questions) ?> questions · <?= number_format($responses) ?> responses</span>
</div>

<?php if ($locked): ?>
    <div class="mb-5 flex items-start gap-3 rounded-2xl border-[1.5px] border-sand bg-white p-4 text-sm text-stone-600">
        <?= icon('lock', 'mt-0.5 text-lg text-gold-600') ?>
        <div>Questions are locked because alumni have already answered. <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/duplicate") ?>" class="inline"><?= csrf_field() ?><button class="font-medium text-brand-700 underline">Duplicate this survey</button></form> to make changes.</div>
    </div>
<?php endif ?>

<div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
    <div class="space-y-3">
        <?php if (! $questions): ?>
            <?= empty_state('list-details', 'No questions yet', 'Add questions on the right, or load the CHED tracer template.', $locked ? '' : '<form method="post" action="' . site_url("admin/surveys/{$survey->id}/template") . '">' . csrf_field() . '<button class="btn-gold">' . icon('certificate') . 'Add CHED template</button></form>') ?>
        <?php endif ?>
        <?php foreach ($questions as $i => $q): ?>
            <?php if ($q->section !== $section): $section = $q->section; ?>
                <p class="eyebrow pt-3"><?= esc($section ?? 'General') ?></p>
            <?php endif ?>
            <details id="q<?= $q->id ?>" class="card group">
                <summary class="flex cursor-pointer list-none items-start gap-3 p-4">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm font-semibold text-brand-700"><?= $i + 1 ?></span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-medium text-brand-900"><?= esc($q->question_text) ?><?= $q->is_required ? ' <span class="text-red-600">*</span>' : '' ?></span>
                        <span class="mt-1 flex flex-wrap items-center gap-2 text-xs text-stone-500"><?= icon($typeIcon[$q->type]) ?><?= esc($types[$q->type]) ?><?= $q->options ? ' · ' . count($q->options) . ' options' : '' ?><?= $q->code ? ' · <code class="rounded bg-cream-100 px-1">' . esc($q->code) . '</code>' : '' ?></span>
                    </span>
                    <?php if (! $locked): ?>
                        <span class="flex shrink-0 items-center gap-1" onclick="event.stopPropagation()">
                            <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions/{$q->id}/move/up") ?>"><?= csrf_field() ?><button class="btn-ghost btn-sm !px-2" aria-label="Move up" <?= $i === 0 ? 'disabled' : '' ?>><?= icon('arrow-up') ?></button></form>
                            <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions/{$q->id}/move/down") ?>"><?= csrf_field() ?><button class="btn-ghost btn-sm !px-2" aria-label="Move down" <?= $i === count($questions) - 1 ? 'disabled' : '' ?>><?= icon('arrow-down') ?></button></form>
                        </span>
                    <?php endif ?>
                    <?= icon('chevron-down', 'mt-1.5 text-stone-400 transition group-open:rotate-180') ?>
                </summary>
                <div class="border-t-[1.5px] border-sand p-4">
                    <?php if ($q->options): ?>
                        <ul class="mb-4 space-y-1 text-sm text-stone-600"><?php foreach ($q->options as $o): ?><li class="flex items-center gap-2"><?= icon($q->type === 'multiple' ? 'square' : 'circle', 'text-stone-300') ?><?= esc($o->label) ?></li><?php endforeach ?></ul>
                    <?php endif ?>
                    <?php if (! $locked): ?>
                        <?= view('admin/surveys/_question_form', ['survey' => $survey, 'q' => $q, 'types' => $types]) ?>
                        <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions/{$q->id}/delete") ?>" class="mt-2 text-right"><?= csrf_field() ?><button class="btn btn-sm text-red-700 hover:bg-red-50" data-confirm="Delete this question?"><?= icon('trash') ?>Delete question</button></form>
                    <?php endif ?>
                </div>
            </details>
        <?php endforeach ?>
    </div>

    <?php if (! $locked): ?>
        <aside class="xl:sticky xl:top-24 xl:self-start">
            <div class="card-pad">
                <h3 class="section-title mb-4">Add a question</h3>
                <?= view('admin/surveys/_question_form', ['survey' => $survey, 'q' => null, 'types' => $types]) ?>
                <?php if ($questions): ?>
                    <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/template") ?>" class="mt-4 border-t-[1.5px] border-sand pt-4"><?= csrf_field() ?><button class="btn-secondary btn-sm w-full" data-confirm="Append the 18 CHED tracer questions?"><?= icon('certificate') ?>Append CHED template</button></form>
                <?php endif ?>
            </div>
        </aside>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
