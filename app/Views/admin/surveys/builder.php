<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url("admin/surveys/{$survey->id}/edit") ?>" class="btn-secondary btn-sm"><?= icon('settings') ?>Settings</a>
<a href="<?= site_url("admin/surveys/{$survey->id}/results") ?>" class="btn-primary btn-sm"><?= icon('chart-pie') ?>Results</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$types    = ['single' => 'One choice', 'multiple' => 'Several choices', 'text' => 'Written answer', 'scale' => 'Rating 1–5', 'date' => 'Date'];
$typeIcon = ['single' => 'circle-dot', 'multiple' => 'checkbox', 'text' => 'align-left', 'scale' => 'star', 'date' => 'calendar'];
$typeTone = ['single' => 'bg-brand-50 text-brand-700 ring-brand-200', 'multiple' => 'bg-violet-50 text-violet-700 ring-violet-200', 'text' => 'bg-[#eef1f5] text-[#4d5869] ring-sand', 'scale' => 'bg-gold-100 text-gold-800 ring-gold-300', 'date' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'];
$section  = null;
$required = count(array_filter($questions, static fn ($q) => $q->is_required));
?>
<a href="<?= site_url('admin/surveys') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>All surveys</a>

<section class="enter mb-6 overflow-hidden rounded-2xl <?= $survey->is_ched_tracer ? 'pattern-navy bg-brand-800 text-white' : 'card' ?>">
    <div class="flex flex-wrap items-center gap-5 p-6">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl <?= $survey->is_ched_tracer ? 'bg-gold-500 text-brand-900' : 'bg-brand-800 text-gold-300' ?>"><?= icon($survey->is_ched_tracer ? 'certificate' : 'clipboard-list', 'text-2xl') ?></span>
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2"><?= status_badge($survey->status) ?><?php if ($locked): ?><span class="inline-flex items-center gap-1 rounded-full bg-gold-100 px-2.5 py-0.5 text-xs font-semibold text-gold-800"><?= icon('lock') ?>Locked</span><?php endif ?></div>
            <h2 class="mt-2 font-serif text-2xl leading-snug font-semibold <?= $survey->is_ched_tracer ? '' : 'text-brand-900' ?>"><?= esc($survey->title) ?></h2>
        </div>
        <div class="flex gap-3">
            <?php foreach ([[count($questions), 'Questions'], [$required, 'Required'], [number_format($responses), 'Responses']] as [$v, $l]): ?>
                <div class="min-w-20 rounded-xl px-4 py-2 text-center <?= $survey->is_ched_tracer ? 'bg-white/10 ring-1 ring-white/20' : 'bg-[#f3f5f8] ring-1 ring-sand' ?>"><p class="font-serif text-2xl font-semibold <?= $survey->is_ched_tracer ? '' : 'text-brand-900' ?>"><?= $v ?></p><p class="text-[11px] font-semibold tracking-wide uppercase <?= $survey->is_ched_tracer ? 'text-brand-200' : 'text-[#6b7585]' ?>"><?= $l ?></p></div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?php if ($locked): ?>
    <div class="mb-5 flex items-start gap-3 rounded-2xl border-[1.5px] border-gold-300 bg-gold-50 p-4 text-sm text-[#3a4455]">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gold-500 text-brand-900"><?= icon('lock') ?></span>
        <div class="pt-1.5">Questions are locked because alumni have already answered. <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/duplicate") ?>" class="inline"><?= csrf_field() ?><button class="font-semibold text-brand-700 underline">Duplicate this survey</button></form> to make changes.</div>
    </div>
<?php endif ?>

<div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
    <div class="space-y-3">
        <?php if (! $questions): ?>
            <?= empty_state('list-details', 'No questions yet', 'Add questions on the right, or load the CHED tracer template.', $locked ? '' : '<form method="post" action="' . site_url("admin/surveys/{$survey->id}/template") . '">' . csrf_field() . '<button class="btn-gold">' . icon('certificate') . 'Add CHED template</button></form>') ?>
        <?php endif ?>
        <?php foreach ($questions as $i => $q): ?>
            <?php if ($q->section !== $section): $section = $q->section; ?>
                <div class="flex items-center gap-3 pt-4 pb-1"><span class="h-px flex-1 bg-sand"></span><p class="rounded-full bg-brand-800 px-3 py-1 text-xs font-semibold tracking-wider text-gold-300 uppercase"><?= esc($section ?? 'General') ?></p><span class="h-px flex-1 bg-sand"></span></div>
            <?php endif ?>
            <details id="q<?= $q->id ?>" class="card group transition hover:border-brand-200 open:border-brand-300 open:shadow-[var(--shadow-pop)]">
                <summary class="flex cursor-pointer list-none items-start gap-3 p-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-800 font-serif text-sm font-semibold text-white"><?= $i + 1 ?></span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-semibold text-brand-900"><?= esc($q->question_text) ?><?= $q->is_required ? ' <span class="text-[#b4483e]" title="Required">*</span>' : '' ?></span>
                        <span class="mt-2 flex flex-wrap items-center gap-1.5 text-xs font-medium">
                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 ring-1 <?= $typeTone[$q->type] ?>"><?= icon($typeIcon[$q->type]) ?><?= esc($types[$q->type]) ?></span>
                            <?php if ($q->options): ?><span class="rounded-full bg-[#eef1f5] px-2 py-0.5 text-[#4d5869]"><?= count($q->options) ?> options</span><?php endif ?>
                            <?php if ($q->code): ?><code class="rounded bg-[#eef1f5] px-1.5 py-0.5 text-[#4d5869]"><?= esc($q->code) ?></code><?php endif ?>
                        </span>
                    </span>
                    <?php if (! $locked): ?>
                        <span class="flex shrink-0 items-center gap-1" onclick="event.stopPropagation()">
                            <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions/{$q->id}/move/up") ?>"><?= csrf_field() ?><button class="btn-ghost btn-sm !px-2" aria-label="Move up" <?= $i === 0 ? 'disabled' : '' ?>><?= icon('arrow-up') ?></button></form>
                            <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions/{$q->id}/move/down") ?>"><?= csrf_field() ?><button class="btn-ghost btn-sm !px-2" aria-label="Move down" <?= $i === count($questions) - 1 ? 'disabled' : '' ?>><?= icon('arrow-down') ?></button></form>
                        </span>
                    <?php endif ?>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[#6b7585] transition group-hover:bg-[#eef1f5]"><?= icon('chevron-down', 'transition group-open:rotate-180') ?></span>
                </summary>
                <div class="border-t-[1.5px] border-sand bg-[#f8fafc] p-4">
                    <?php if ($q->options): ?>
                        <ul class="mb-4 grid gap-1.5 text-sm sm:grid-cols-2"><?php foreach ($q->options as $o): ?><li class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-[#3a4455] ring-1 ring-sand"><?= icon($q->type === 'multiple' ? 'square' : 'circle', 'text-[#8b95a5]') ?><?= esc($o->label) ?></li><?php endforeach ?></ul>
                    <?php endif ?>
                    <?php if (! $locked): ?>
                        <?= view('admin/surveys/_question_form', ['survey' => $survey, 'q' => $q, 'types' => $types]) ?>
                        <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions/{$q->id}/delete") ?>" class="mt-2 text-right"><?= csrf_field() ?><button class="btn btn-sm text-[#8a2a24] hover:bg-[#f8e7e5]" data-confirm="Delete this question?"><?= icon('trash') ?>Delete question</button></form>
                    <?php endif ?>
                </div>
            </details>
        <?php endforeach ?>
    </div>

    <?php if (! $locked): ?>
        <aside class="xl:sticky xl:top-24 xl:self-start">
            <div class="card overflow-hidden">
                <div class="flex items-center gap-2 bg-brand-800 px-5 py-4 text-white"><?= icon('circle-plus', 'text-xl text-gold-300') ?><h3 class="font-serif text-lg font-semibold">Add a question</h3></div>
                <div class="p-5">
                    <?= view('admin/surveys/_question_form', ['survey' => $survey, 'q' => null, 'types' => $types]) ?>
                    <?php if ($questions): ?>
                        <form method="post" action="<?= site_url("admin/surveys/{$survey->id}/template") ?>" class="mt-4 border-t-[1.5px] border-sand pt-4"><?= csrf_field() ?><button class="btn-secondary btn-sm w-full" data-confirm="Append the 18 CHED tracer questions?"><?= icon('certificate') ?>Append CHED template</button></form>
                    <?php endif ?>
                </div>
            </div>
        </aside>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
