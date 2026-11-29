<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/surveys/new') ?>" class="btn-primary"><?= icon('plus') ?>New survey</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if (! $rows): ?>
    <?= empty_state('clipboard-list', 'Run your first tracer study', 'Start from the CHED Graduate Tracer Study template, then target the batches you want to reach.', '<a href="' . site_url('admin/surveys/new') . '" class="btn-primary">Create survey</a>') ?>
<?php else: ?>
    <?php
    $open      = count(array_filter($rows, static fn ($s) => $s->status === 'open'));
    $responses = array_sum(array_map(static fn ($s) => (int) $s->responses, $rows));
    $targeted  = array_sum(array_map(static fn ($s) => (int) $s->targeted, $rows));
    ?>
    <?= summary_strip([
        ['clipboard-list', count($rows), 'Surveys', 'brand'],
        ['player-play', $open, 'Open now', 'green'],
        ['message-check', number_format($responses), 'Responses collected', 'gold'],
        ['percentage', ($targeted ? round($responses / $targeted * 100) : 0) . '%', 'Overall response rate', 'violet'],
    ]) ?>
    <div class="grid gap-5 xl:grid-cols-2">
        <?php foreach ($rows as $i => $s): ?>
            <?php
            $rate     = $s->targeted ? min(100, (int) round($s->responses / $s->targeted * 100)) : 0;
            $daysLeft = ($s->status === 'open' && $s->closes_at) ? (int) ceil((strtotime($s->closes_at) - time()) / 86400) : null;
            $ched     = (bool) $s->is_ched_tracer;
            ?>
            <article class="enter card group flex flex-col transition duration-300 hover:-translate-y-0.5 hover:shadow-[var(--shadow-pop)] motion-reduce:hover:translate-y-0" style="animation-delay: <?= min($i, 6) * 50 ?>ms">
                <div class="relative flex items-center gap-3 rounded-t-[10px] px-5 py-3 <?= $ched ? 'bg-brand-800 text-white' : 'bg-[#eef1f5] text-brand-900' ?>">
                    <span class="grid h-9 w-9 place-items-center rounded-lg <?= $ched ? 'bg-gold-500 text-brand-900' : 'bg-white text-brand-700 ring-1 ring-sand' ?>"><?= icon($ched ? 'certificate' : 'clipboard-list', 'text-lg') ?></span>
                    <p class="text-xs font-semibold tracking-wider uppercase <?= $ched ? 'text-gold-300' : 'text-[#566173]' ?>"><?= $ched ? 'CHED Graduate Tracer' : 'Alumni survey' ?></p>
                    <span class="ml-auto"><?= status_badge($s->status) ?></span>
                    <details data-menu class="relative">
                        <summary class="grid h-8 w-8 cursor-pointer list-none place-items-center rounded-lg transition <?= $ched ? 'hover:bg-white/10' : 'hover:bg-white' ?>" aria-label="More actions"><?= icon('dots') ?></summary>
                        <div class="absolute right-0 z-10 mt-1 w-48 rounded-xl border-[1.5px] border-sand bg-white py-1 text-sm text-ink shadow-[var(--shadow-pop)]">
                            <a href="<?= site_url("admin/surveys/{$s->id}/edit") ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-cream"><?= icon('settings') ?>Settings</a>
                            <a href="<?= site_url("admin/surveys/{$s->id}") ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-cream"><?= icon('list-details') ?>Questions</a>
                            <a href="<?= site_url("admin/surveys/{$s->id}/export") ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-cream"><?= icon('download') ?>Export CSV</a>
                            <form method="post" action="<?= site_url("admin/surveys/{$s->id}/duplicate") ?>"><?= csrf_field() ?><button class="flex w-full items-center gap-2 px-3 py-2 text-left hover:bg-cream"><?= icon('copy') ?>Duplicate</button></form>
                        </div>
                    </details>
                </div>
                <div class="flex flex-1 gap-5 p-5">
                    <div class="min-w-0 flex-1">
                        <h3 class="font-serif text-xl leading-snug font-semibold text-brand-900"><a href="<?= site_url('admin/surveys/' . $s->id) ?>" class="hover:underline"><?= esc($s->title) ?></a></h3>
                        <div class="mt-3 flex flex-wrap gap-1.5 text-xs font-medium">
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#eef1f5] px-2.5 py-1 text-[#4d5869]"><?= icon('users') ?><?= $s->target_batch_from || $s->target_batch_to ? 'Batches ' . esc(($s->target_batch_from ?? '…') . '–' . ($s->target_batch_to ?? '…')) : 'All batches' ?></span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#eef1f5] px-2.5 py-1 text-[#4d5869]"><?= icon('school') ?><?= esc($s->program_code ?? 'All programs') ?></span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#eef1f5] px-2.5 py-1 text-[#4d5869]"><?= icon('list-numbers') ?><?= (int) $s->questions ?> questions</span>
                        </div>
                        <p class="mt-3 flex items-center gap-1.5 text-sm text-[#566173]"><?= icon('calendar') ?><?= $s->opens_at ? esc(date('M j, Y', strtotime($s->opens_at))) : 'No start date' ?> – <?= $s->closes_at ? esc(date('M j, Y', strtotime($s->closes_at))) : 'no end date' ?></p>
                        <?php if ($daysLeft !== null && $daysLeft >= 0): ?><p class="mt-2 inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-semibold <?= $daysLeft <= 7 ? 'bg-[#f8e7e5] text-[#8a2a24]' : 'bg-emerald-50 text-emerald-700' ?>"><?= icon('hourglass') ?><?= $daysLeft === 0 ? 'Closes today' : "Closes in {$daysLeft} day" . ($daysLeft === 1 ? '' : 's') ?></p><?php endif ?>
                    </div>
                    <div class="flex flex-col items-center">
                        <?= progress_ring($rate, $rate >= 60 ? 'stroke-emerald-600' : ($rate >= 30 ? 'stroke-gold-500' : 'stroke-brand-500'), 'h-24 w-24', 'responded') ?>
                        <p class="mt-2 text-xs text-[#6b7585]"><span class="font-semibold text-brand-900"><?= number_format($s->responses) ?></span> of <?= number_format($s->targeted) ?></p>
                    </div>
                </div>
                <div class="flex gap-2 rounded-b-[10px] border-t-[1.5px] border-sand bg-[#f8fafc] px-5 py-3">
                    <a href="<?= site_url("admin/surveys/{$s->id}/results") ?>" class="btn-primary btn-sm"><?= icon('chart-pie') ?>Results</a>
                    <a href="<?= site_url("admin/surveys/{$s->id}") ?>" class="btn-secondary btn-sm"><?= icon('pencil') ?>Questions</a>
                    <a href="<?= site_url("admin/surveys/{$s->id}/export") ?>" class="btn-ghost btn-sm ml-auto"><?= icon('download') ?>CSV</a>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
