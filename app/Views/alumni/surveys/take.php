<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$readonly = (bool) $response;
$old      = (array) (old('q') ?? []);
$section  = null;
$val      = static function ($q) use ($old, $mine, $readonly) {
    if ($readonly) {
        return $mine[$q->id] ?? [];
    }

    return isset($old[$q->id]) ? (array) $old[$q->id] : [];
};
?>
<a href="<?= site_url('alumni/surveys') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Surveys</a>
<div class="mx-auto max-w-3xl">
    <header class="rounded-3xl bg-brand-800 p-6 text-white sm:p-8">
        <?php if ($survey->is_ched_tracer): ?><span class="badge-gold"><?= icon('certificate') ?>CHED Graduate Tracer Study</span><?php endif ?>
        <h2 class="mt-3 font-serif text-3xl font-semibold"><?= esc($survey->title) ?></h2>
        <?php if ($survey->description): ?><p class="mt-2 text-brand-100"><?= esc($survey->description) ?></p><?php endif ?>
        <?php if ($readonly): ?>
            <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-sm"><?= icon('circle-check', 'text-gold-300') ?>Submitted <?= esc(date('M j, Y', strtotime($response->submitted_at))) ?> — thank you!</p>
        <?php else: ?>
            <p class="mt-4 text-sm text-brand-200"><span class="text-red-300">*</span> marks a required question.</p>
        <?php endif ?>
    </header>

    <form method="post" action="<?= site_url('alumni/surveys/' . $survey->id) ?>" class="mt-6 space-y-4">
        <?= csrf_field() ?>
        <?php foreach ($questions as $i => $q): ?>
            <?php if ($q->section !== $section): $section = $q->section; ?>
                <p class="eyebrow pt-4"><?= esc($section ?? '') ?></p>
            <?php endif ?>
            <?php $v = $val($q); $err = ui_field_error('q' . $q->id); ?>
            <fieldset class="card-pad <?= $err ? '!border-red-300 ring-4 ring-red-50' : '' ?>">
                <legend class="sr-only">Question <?= $i + 1 ?></legend>
                <p class="font-medium text-brand-900"><span class="mr-1 text-stone-400"><?= $i + 1 ?>.</span><?= esc($q->question_text) ?><?= $q->is_required ? ' <span class="text-red-600">*</span>' : '' ?></p>
                <?php if ($q->help_text): ?><p class="mt-1 text-xs text-stone-500"><?= esc($q->help_text) ?></p><?php endif ?>
                <div class="mt-3">
                    <?php if ($q->type === 'single' || $q->type === 'multiple'): ?>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <?php foreach ($q->options as $o): ?>
                                <?php $on = in_array((string) $o->id, array_map('strval', $v), true); ?>
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border-[1.5px] px-3 py-2.5 text-sm transition has-[:checked]:border-brand-700 has-[:checked]:bg-brand-50 <?= $readonly ? 'cursor-default' : 'hover:border-brand-300' ?> border-sand">
                                    <input type="<?= $q->type === 'single' ? 'radio' : 'checkbox' ?>" name="q[<?= $q->id ?>]<?= $q->type === 'multiple' ? '[]' : '' ?>" value="<?= $o->id ?>" <?= $on ? 'checked' : '' ?> <?= $readonly ? 'disabled' : '' ?> class="mt-0.5 accent-brand-800">
                                    <span><?= esc($o->label) ?></span>
                                </label>
                            <?php endforeach ?>
                        </div>
                    <?php elseif ($q->type === 'scale'): ?>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ([1 => 'Very dissatisfied', 2 => '', 3 => 'Neutral', 4 => '', 5 => 'Very satisfied'] as $n => $hint): ?>
                                <label class="flex cursor-pointer flex-col items-center gap-1">
                                    <input type="radio" name="q[<?= $q->id ?>]" value="<?= $n ?>" <?= in_array((string) $n, array_map('strval', $v), true) ? 'checked' : '' ?> <?= $readonly ? 'disabled' : '' ?> class="peer sr-only">
                                    <span class="grid h-12 w-12 place-items-center rounded-full border-[1.5px] border-sand bg-white font-serif text-lg font-semibold text-brand-800 transition peer-checked:border-gold-500 peer-checked:bg-gold-400 peer-focus-visible:ring-2 peer-focus-visible:ring-gold-500"><?= $n ?></span>
                                    <span class="h-4 text-[11px] text-stone-500"><?= esc($hint) ?></span>
                                </label>
                            <?php endforeach ?>
                        </div>
                    <?php elseif ($q->type === 'date'): ?>
                        <input type="date" name="q[<?= $q->id ?>]" value="<?= esc((string) ($v[0] ?? '')) ?>" <?= $readonly ? 'disabled' : '' ?> class="input sm:w-56">
                    <?php else: ?>
                        <textarea name="q[<?= $q->id ?>]" rows="3" maxlength="2000" <?= $readonly ? 'disabled' : '' ?> class="input"><?= esc((string) ($v[0] ?? '')) ?></textarea>
                    <?php endif ?>
                </div>
                <?php if ($err): ?><p class="mt-2 flex items-center gap-1 text-sm text-red-600"><?= icon('alert-circle') ?><?= esc($err) ?></p><?php endif ?>
            </fieldset>
        <?php endforeach ?>

        <?php if (! $readonly): ?>
            <div class="sticky bottom-20 z-10 flex items-center justify-between gap-3 rounded-2xl border-[1.5px] border-sand bg-white/95 p-4 shadow-[var(--shadow-pop)] backdrop-blur md:bottom-4">
                <p class="text-sm text-stone-500">You can only submit once.</p>
                <button class="btn-primary"><?= icon('send') ?>Submit answers</button>
            </div>
        <?php endif ?>
    </form>
</div>
<?= $this->endSection() ?>
