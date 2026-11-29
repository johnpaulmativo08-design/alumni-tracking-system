<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url("admin/surveys/{$survey->id}/export") ?>" class="btn-secondary btn-sm"><?= icon('download') ?>Export CSV</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$rate = $targeted ? round($total / $targeted * 100, 1) : 0;
$max  = $byProgram ? max(array_column($byProgram, 'n')) : 1;
$palette = ['bg-brand-700', 'bg-gold-500', 'bg-emerald-600', 'bg-violet-600', 'bg-brand-400', 'bg-[#b4483e]', 'bg-[#8b95a5]'];
?>
<a href="<?= site_url('admin/surveys') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>All surveys</a>

<section class="enter pattern-navy overflow-hidden rounded-2xl bg-brand-800 text-white shadow-[var(--shadow-pop)]">
    <div class="flex flex-wrap items-center gap-6 p-6 sm:p-8">
        <div class="h-32 w-32 shrink-0 rounded-full bg-white p-2 shadow-[var(--shadow-card)]">
            <?= progress_ring((int) round($rate), 'stroke-gold-500', 'h-full w-full', 'response') ?>
        </div>
        <div class="min-w-0 flex-1">
            <p class="eyebrow !text-gold-300">Survey results</p>
            <h2 class="mt-2 font-serif text-3xl leading-tight font-semibold"><?= esc($survey->title) ?></h2>
            <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-brand-100"><span class="inline-flex items-center gap-1.5"><?= icon('calendar', 'text-gold-300') ?><?= $survey->opens_at ? esc(date('M j, Y', strtotime($survey->opens_at))) : '—' ?> – <?= $survey->closes_at ? esc(date('M j, Y', strtotime($survey->closes_at))) : 'open' ?></span><?= status_badge($survey->status) ?></p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-xl bg-white/10 px-5 py-3 text-center ring-1 ring-white/20"><p class="font-serif text-3xl font-semibold"><?= number_format($total) ?></p><p class="text-xs font-semibold tracking-wide text-brand-200 uppercase">Responses</p></div>
            <div class="rounded-xl bg-white/10 px-5 py-3 text-center ring-1 ring-white/20"><p class="font-serif text-3xl font-semibold"><?= number_format($targeted) ?></p><p class="text-xs font-semibold tracking-wide text-brand-200 uppercase">Targeted</p></div>
        </div>
    </div>
</section>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_20rem]">
    <div class="space-y-4">
        <?php foreach ($questions as $i => $q): ?>
            <section class="enter card overflow-hidden" style="animation-delay: <?= min($i, 8) * 40 ?>ms">
                <div class="flex items-start gap-3 border-b-[1.5px] border-sand px-5 py-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-800 font-serif text-sm font-semibold text-white">Q<?= $i + 1 ?></span>
                    <div class="min-w-0 flex-1"><h3 class="font-semibold text-brand-900"><?= esc($q->question_text) ?></h3><p class="mt-0.5 text-xs text-[#6b7585]"><?= number_format($q->answered) ?> answered</p></div>
                </div>
                <div class="p-5">
                    <?php if (in_array($q->type, ['single', 'multiple'], true)): ?>
                        <?php $sum = max(1, $q->type === 'single' ? array_sum(array_column($q->options, 'n')) : $q->answered); $top = max(array_column($q->options, 'n') ?: [0]); ?>
                        <ul class="space-y-3">
                            <?php foreach ($q->options as $k => $o): $pct = round($o->n / $sum * 100); $lead = $o->n === $top && $top > 0; ?>
                                <li>
                                    <div class="flex justify-between gap-3 text-sm"><span class="flex items-center gap-2 <?= $lead ? 'font-semibold text-brand-900' : 'text-[#3a4455]' ?>"><span class="h-2.5 w-2.5 shrink-0 rounded-full <?= $palette[$k % count($palette)] ?>"></span><?= esc($o->label) ?><?php if ($lead): ?><span class="rounded bg-gold-100 px-1.5 text-[10px] font-bold tracking-wide text-gold-800 uppercase">Top</span><?php endif ?></span><span class="shrink-0 font-medium text-[#566173]"><?= number_format($o->n) ?> · <span class="text-brand-900"><?= $pct ?>%</span></span></div>
                                    <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-[#e8ecf2]"><div class="h-full rounded-full <?= $palette[$k % count($palette)] ?>" style="width: <?= $pct ?>%"></div></div>
                                </li>
                            <?php endforeach ?>
                        </ul>
                        <?php if ($q->type === 'multiple'): ?><p class="mt-3 text-xs text-[#6b7585]">Several answers allowed — percentages are of people who answered.</p><?php endif ?>
                    <?php elseif ($q->type === 'scale'): ?>
                        <?php $n = max(1, array_sum($q->dist)); ?>
                        <div class="flex items-end gap-6">
                            <div class="rounded-2xl bg-gold-100 px-5 py-4 text-center ring-1 ring-gold-300"><p class="font-serif text-4xl font-semibold text-gold-800"><?= $q->avg ?? '—' ?></p><p class="text-xs font-semibold text-gold-800">average / 5</p></div>
                            <div class="flex flex-1 items-end gap-2" style="height: 6rem">
                                <?php foreach ($q->dist as $v => $c): ?>
                                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-1"><span class="text-[11px] font-semibold text-[#566173]"><?= (int) $c ?></span><div class="w-full rounded-t-lg bg-gradient-to-t from-brand-700 to-brand-400" style="height: <?= max(4, round($c / $n * 100)) ?>%"></div><span class="flex items-center gap-0.5 text-xs font-semibold text-[#566173]"><?= $v ?><?= icon('star-filled', 'text-gold-500 text-[10px]') ?></span></div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if (empty($q->samples)): ?><p class="text-sm text-[#6b7585]">No written answers yet.</p><?php endif ?>
                        <ul class="space-y-2">
                            <?php foreach ($q->samples ?? [] as $a): ?><li class="flex gap-2 rounded-xl border-l-4 border-brand-300 bg-[#f8fafc] px-4 py-2.5 text-sm text-[#3a4455]"><?= icon('quote', 'mt-0.5 text-brand-300') ?><span><?= esc($a->answer_text) ?></span></li><?php endforeach ?>
                        </ul>
                        <?php if (! empty($q->samples)): ?><p class="mt-3 text-xs text-[#6b7585]">Latest 8 shown. Export CSV for all.</p><?php endif ?>
                    <?php endif ?>
                </div>
            </section>
        <?php endforeach ?>
    </div>
    <aside class="card self-start overflow-hidden xl:sticky xl:top-24">
        <div class="flex items-center gap-2 bg-brand-800 px-5 py-4 text-white"><?= icon('school', 'text-xl text-gold-300') ?><h3 class="font-serif text-lg font-semibold">Responses by program</h3></div>
        <div class="p-5">
            <?php if (! $byProgram): ?><p class="text-sm text-[#6b7585]">No responses yet.</p><?php endif ?>
            <ul class="space-y-3">
                <?php foreach ($byProgram as $k => $p): ?>
                    <li class="text-sm"><div class="flex justify-between"><span class="font-semibold text-brand-900"><?= esc($p->code) ?></span><span class="font-medium text-[#566173]"><?= $p->n ?></span></div><div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[#e8ecf2]"><div class="h-full rounded-full <?= $k === 0 ? 'bg-gold-500' : 'bg-brand-700' ?>" style="width: <?= round($p->n / $max * 100) ?>%"></div></div></li>
                <?php endforeach ?>
            </ul>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
