<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/surveys/new') ?>" class="btn-primary"><?= icon('plus') ?>New survey</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if (! $rows): ?>
    <?= empty_state('clipboard-list', 'Run your first tracer study', 'Start from the CHED Graduate Tracer Study template, then target the batches you want to reach.', '<a href="' . site_url('admin/surveys/new') . '" class="btn-primary">Create survey</a>') ?>
<?php else: ?>
    <div class="grid gap-4 lg:grid-cols-2">
        <?php foreach ($rows as $s): ?>
            <?php $rate = $s->targeted ? min(100, round($s->responses / $s->targeted * 100)) : 0; ?>
            <article class="card-pad flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <?= status_badge($s->status) ?>
                            <?php if ($s->is_ched_tracer): ?><span class="badge-gold"><?= icon('certificate') ?>CHED tracer</span><?php endif ?>
                        </div>
                        <h3 class="mt-2 font-serif text-lg font-semibold text-brand-900"><a href="<?= site_url('admin/surveys/' . $s->id) ?>" class="hover:underline"><?= esc($s->title) ?></a></h3>
                        <p class="mt-1 text-sm text-stone-500">
                            <?= $s->target_batch_from || $s->target_batch_to ? 'Batches ' . esc(($s->target_batch_from ?? '…') . '–' . ($s->target_batch_to ?? '…')) : 'All batches' ?>
                            · <?= esc($s->program_code ?? 'All programs') ?> · <?= (int) $s->questions ?> questions
                        </p>
                        <p class="text-xs text-stone-400"><?= $s->opens_at ? esc(date('M j, Y', strtotime($s->opens_at))) : 'No start date' ?> – <?= $s->closes_at ? esc(date('M j, Y', strtotime($s->closes_at))) : 'no end date' ?></p>
                    </div>
                    <details data-menu class="relative">
                        <summary class="btn-ghost btn-sm cursor-pointer list-none" aria-label="More actions"><?= icon('dots') ?></summary>
                        <div class="absolute right-0 z-10 mt-1 w-48 rounded-xl border-[1.5px] border-sand bg-white py-1 text-sm shadow-[var(--shadow-pop)]">
                            <a href="<?= site_url("admin/surveys/{$s->id}/edit") ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-cream"><?= icon('settings') ?>Settings</a>
                            <a href="<?= site_url("admin/surveys/{$s->id}") ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-cream"><?= icon('list-details') ?>Questions</a>
                            <a href="<?= site_url("admin/surveys/{$s->id}/export") ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-cream"><?= icon('download') ?>Export CSV</a>
                            <form method="post" action="<?= site_url("admin/surveys/{$s->id}/duplicate") ?>"><?= csrf_field() ?><button class="flex w-full items-center gap-2 px-3 py-2 text-left hover:bg-cream"><?= icon('copy') ?>Duplicate</button></form>
                        </div>
                    </details>
                </div>
                <div class="mt-5">
                    <div class="flex items-baseline justify-between text-sm"><span class="text-stone-500">Responses</span><span><span class="font-serif text-xl font-semibold text-brand-900"><?= number_format($s->responses) ?></span> <span class="text-stone-500">of <?= number_format($s->targeted) ?> · <?= $rate ?>%</span></span></div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-cream-100"><div class="h-full rounded-full <?= $rate >= 60 ? 'bg-emerald-600' : 'bg-brand-500' ?>" style="width: <?= $rate ?>%"></div></div>
                </div>
                <div class="mt-5 flex gap-2">
                    <a href="<?= site_url("admin/surveys/{$s->id}/results") ?>" class="btn-primary btn-sm"><?= icon('chart-pie') ?>Results</a>
                    <a href="<?= site_url("admin/surveys/{$s->id}") ?>" class="btn-secondary btn-sm"><?= icon('pencil') ?>Questions</a>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
