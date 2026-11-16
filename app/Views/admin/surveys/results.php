<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url("admin/surveys/{$survey->id}/export") ?>" class="btn-secondary btn-sm"><?= icon('download') ?>Export CSV</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $rate = $targeted ? round($total / $targeted * 100, 1) : 0; $max = $byProgram ? max(array_column($byProgram, 'n')) : 1; ?>
<a href="<?= site_url('admin/surveys') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>All surveys</a>

<div class="grid gap-4 sm:grid-cols-3">
    <div class="stat !border-brand-800 !bg-brand-800 text-white"><p class="stat-label !text-brand-200"><?= icon('users', 'text-gold-300') ?>Responses</p><p class="stat-value !text-white"><?= number_format($total) ?></p><p class="mt-1 text-xs text-brand-200">of <?= number_format($targeted) ?> targeted alumni</p></div>
    <div class="stat"><p class="stat-label"><?= icon('percentage', 'text-gold-600') ?>Response rate</p><p class="stat-value"><?= $rate ?>%</p><div class="mt-2 h-2 overflow-hidden rounded-full bg-cream-100"><div class="h-full rounded-full bg-brand-500" style="width: <?= min(100, $rate) ?>%"></div></div></div>
    <div class="stat"><p class="stat-label"><?= icon('calendar', 'text-gold-600') ?>Window</p><p class="mt-2 font-medium text-brand-900"><?= $survey->opens_at ? esc(date('M j, Y', strtotime($survey->opens_at))) : '—' ?> – <?= $survey->closes_at ? esc(date('M j, Y', strtotime($survey->closes_at))) : 'open' ?></p><p class="mt-1"><?= status_badge($survey->status) ?></p></div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_20rem]">
    <div class="space-y-4">
        <?php foreach ($questions as $i => $q): ?>
            <section class="card-pad">
                <p class="text-xs text-stone-500">Q<?= $i + 1 ?> · <?= number_format($q->answered) ?> answered</p>
                <h3 class="mt-1 font-medium text-brand-900"><?= esc($q->question_text) ?></h3>
                <?php if (in_array($q->type, ['single', 'multiple'], true)): ?>
                    <?php $sum = max(1, $q->type === 'single' ? array_sum(array_column($q->options, 'n')) : $q->answered); $top = max(array_column($q->options, 'n') ?: [0]); ?>
                    <ul class="mt-4 space-y-2.5">
                        <?php foreach ($q->options as $o): $pct = round($o->n / $sum * 100); ?>
                            <li>
                                <div class="flex justify-between gap-3 text-sm"><span class="<?= $o->n === $top && $top > 0 ? 'font-medium text-brand-900' : 'text-stone-600' ?>"><?= esc($o->label) ?></span><span class="shrink-0 text-stone-500"><?= number_format($o->n) ?> · <?= $pct ?>%</span></div>
                                <div class="mt-1 h-2 overflow-hidden rounded-full bg-cream-100"><div class="h-full rounded-full <?= $o->n === $top && $top > 0 ? 'bg-brand-500' : 'bg-brand-700' ?>" style="width: <?= $pct ?>%"></div></div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                    <?php if ($q->type === 'multiple'): ?><p class="mt-2 text-xs text-stone-400">Several answers allowed — percentages are of people who answered.</p><?php endif ?>
                <?php elseif ($q->type === 'scale'): ?>
                    <?php $n = max(1, array_sum($q->dist)); ?>
                    <div class="mt-4 flex items-end gap-6">
                        <p><span class="font-serif text-4xl font-semibold text-brand-900"><?= $q->avg ?? '—' ?></span><span class="text-stone-500"> / 5</span></p>
                        <div class="flex flex-1 items-end gap-2" style="height: 5rem">
                            <?php foreach ($q->dist as $v => $c): ?>
                                <div class="flex flex-1 flex-col items-center gap-1"><div class="w-full rounded-t-md bg-brand-700" style="height: <?= max(4, round($c / $n * 100)) ?>%"></div><span class="text-xs text-stone-500"><?= $v ?></span></div>
                            <?php endforeach ?>
                        </div>
                    </div>
                <?php else: ?>
                    <?php if (empty($q->samples)): ?><p class="mt-3 text-sm text-stone-400">No written answers yet.</p><?php endif ?>
                    <ul class="mt-3 space-y-2">
                        <?php foreach ($q->samples ?? [] as $a): ?><li class="rounded-xl bg-cream px-3 py-2 text-sm text-stone-700">“<?= esc($a->answer_text) ?>”</li><?php endforeach ?>
                    </ul>
                    <?php if (! empty($q->samples)): ?><p class="mt-2 text-xs text-stone-400">Latest 8 shown. Export CSV for all.</p><?php endif ?>
                <?php endif ?>
            </section>
        <?php endforeach ?>
    </div>
    <aside class="card-pad xl:sticky xl:top-24 xl:self-start">
        <h3 class="section-title mb-4">Responses by program</h3>
        <?php if (! $byProgram): ?><p class="text-sm text-stone-500">No responses yet.</p><?php endif ?>
        <ul class="space-y-2">
            <?php foreach ($byProgram as $p): ?>
                <li class="text-sm"><div class="flex justify-between"><span><?= esc($p->code) ?></span><span class="text-stone-500"><?= $p->n ?></span></div><div class="mt-1 h-1.5 rounded-full bg-cream-100"><div class="h-full rounded-full bg-brand-700" style="width: <?= round($p->n / $max * 100) ?>%"></div></div></li>
            <?php endforeach ?>
        </ul>
    </aside>
</div>
<?= $this->endSection() ?>
