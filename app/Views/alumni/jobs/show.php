<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php $types = \App\Controllers\Alumni\Jobs::TYPES; ?>
<a href="<?= site_url('alumni/jobs') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Job board</a>
<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <article class="card-pad sm:p-8">
        <?php if ($j->status !== 'approved'): ?><div class="mb-4"><?= status_badge($j->status, $j->status === 'pending' ? 'Waiting for review' : null) ?></div><?php endif ?>
        <div class="flex items-start gap-4">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-brand-800 font-serif text-2xl font-semibold text-gold-300"><?= esc(mb_strtoupper(mb_substr($j->company, 0, 1))) ?></span>
            <div><h2 class="page-title"><?= esc($j->title) ?></h2><p class="text-stone-600"><?= esc($j->company) ?></p></div>
        </div>
        <div class="mt-4 flex flex-wrap gap-2 text-sm">
            <span class="badge-navy"><?= icon('map-pin') ?><?= esc($j->location) ?></span>
            <span class="badge-gray"><?= esc($types[$j->employment_type]) ?></span>
            <?php if ($j->industry): ?><span class="badge-gray"><?= esc($j->industry) ?></span><?php endif ?>
            <?php foreach (array_filter(explode(',', (string) $j->program_tags)) as $t): ?><span class="badge-gold"><?= esc($t) ?></span><?php endforeach ?>
        </div>
        <div class="mt-6 leading-relaxed whitespace-pre-line text-stone-700"><?= esc($j->description) ?></div>
    </article>
    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card-pad">
            <p class="text-sm font-medium">How to apply</p>
            <?php if ($j->apply_url): ?><a href="<?= esc($j->apply_url, 'attr') ?>" target="_blank" rel="noopener noreferrer nofollow" class="btn-primary mt-3 w-full"><?= icon('external-link') ?>Apply online</a><?php endif ?>
            <?php if ($j->apply_email): ?><a href="mailto:<?= esc($j->apply_email, 'attr') ?>?subject=<?= rawurlencode('Application: ' . $j->title) ?>" class="btn-secondary mt-2 w-full"><?= icon('mail') ?><?= esc($j->apply_email) ?></a><?php endif ?>
            <p class="mt-3 text-xs text-stone-500">Posted <?= esc(date('M j, Y', strtotime($j->created_at))) ?><?= $j->expires_at ? ' · open until ' . esc(date('M j, Y', strtotime($j->expires_at))) : '' ?></p>
        </div>
        <?php if ($j->first_name): ?>
            <div class="card-pad flex items-center gap-3">
                <?= initials_avatar($j->first_name, $j->last_name) ?>
                <div class="text-sm"><p class="text-xs text-stone-500">Shared by</p><p class="font-medium"><?= esc("{$j->first_name} {$j->last_name}") ?></p><p class="text-xs text-stone-500"><?= esc($j->poster_program) ?> · Batch <?= esc($j->batch_year) ?></p></div>
            </div>
        <?php endif ?>
        <?php if ($mine): ?><a href="<?= site_url("alumni/jobs/{$j->id}/edit") ?>" class="btn-secondary w-full"><?= icon('pencil') ?>Edit my post</a><?php endif ?>
        <p class="px-1 text-xs text-stone-400"><?= icon('shield-check') ?> Never pay a fee to apply. Report suspicious posts to the Alumni Office.</p>
    </aside>
</div>
<?= $this->endSection() ?>
