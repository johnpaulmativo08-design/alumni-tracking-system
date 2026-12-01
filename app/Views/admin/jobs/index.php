<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/job-posts/new') ?>" class="btn-primary"><?= icon('plus') ?>Post a job</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$types = \App\Controllers\Alumni\Jobs::TYPES;
$tabs  = ['pending' => ['In review', 'clock'], 'approved' => ['Live', 'circle-check'], 'rejected' => ['Rejected', 'circle-x'], 'closed' => ['Closed', 'lock']];
$tiles = ['bg-brand-700 text-white', 'bg-gold-500 text-brand-900', 'bg-emerald-600 text-white', 'bg-violet-600 text-white', 'bg-[#b4483e] text-white', 'bg-brand-400 text-white'];
?>
<?= summary_strip([
    ['clock', (int) ($counts['pending'] ?? 0), 'Waiting for review', (int) ($counts['pending'] ?? 0) ? 'gold' : 'brand'],
    ['circle-check', (int) ($counts['approved'] ?? 0), 'Live on the board', 'green'],
    ['circle-x', (int) ($counts['rejected'] ?? 0), 'Rejected', 'red'],
    ['lock', (int) ($counts['closed'] ?? 0), 'Closed', 'brand'],
]) ?>
<?= pill_tabs(array_map(static fn ($k, $t) => [site_url('admin/jobs?status=' . $k), $t[0], $t[1], $counts[$k] ?? 0, $status === $k], array_keys($tabs), $tabs), 'Job post status') ?>
<?php if (! $rows): ?>
    <?= empty_state($status === 'pending' ? 'mood-smile' : 'briefcase', $status === 'pending' ? 'Nothing to review' : 'No posts here', $status === 'pending' ? 'New job posts from alumni will wait here for your approval.' : '') ?>
<?php else: ?>
    <div class="grid gap-4 lg:grid-cols-2">
        <?php foreach ($rows as $i => $j): $tile = $tiles[crc32((string) $j->company) % count($tiles)]; ?>
            <a href="<?= site_url('admin/jobs/' . $j->id) ?>" class="enter card group flex flex-col p-5 transition duration-300 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[var(--shadow-pop)] motion-reduce:hover:translate-y-0 <?= $status === 'pending' ? 'border-l-4 !border-l-gold-500' : '' ?>" style="animation-delay: <?= min($i, 8) * 40 ?>ms">
                <div class="flex items-start gap-4">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl font-serif text-2xl font-semibold <?= $tile ?>"><?= esc(mb_strtoupper(mb_substr(trim((string) $j->company), 0, 1))) ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-serif text-lg leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($j->title) ?></p>
                        <p class="mt-0.5 font-medium text-[#4d5869]"><?= esc($j->company) ?></p>
                    </div>
                    <?= status_badge($j->status, $tabs[$j->status][0] ?? null) ?>
                </div>
                <div class="mt-4 flex flex-wrap gap-1.5 text-xs font-medium">
                    <span class="inline-flex items-center gap-1 rounded-full bg-[#eef1f5] px-2.5 py-1 text-[#4d5869]"><?= icon('map-pin') ?><?= esc($j->location) ?></span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2.5 py-1 text-brand-700"><?= icon('clock-hour-4') ?><?= esc($types[$j->employment_type]) ?></span>
                    <?php if (! empty($j->industry)): ?><span class="inline-flex items-center gap-1 rounded-full bg-[#eef1f5] px-2.5 py-1 text-[#4d5869]"><?= icon('building') ?><?= esc($j->industry) ?></span><?php endif ?>
                </div>
                <div class="mt-4 flex items-center justify-between gap-3 border-t-[1.5px] border-sand pt-3 text-xs text-[#6b7585]">
                    <span class="flex min-w-0 items-center gap-1.5"><?= icon('user') ?><span class="truncate"><?= esc($j->poster_email ?? 'Alumni Office') ?></span> · <?= esc(time_ago($j->created_at)) ?></span>
                    <span class="<?= $status === 'pending' ? 'btn-gold' : 'btn-secondary' ?> btn-sm shrink-0"><?= $status === 'pending' ? 'Review' : 'Open' ?><?= icon('arrow-right') ?></span>
                </div>
            </a>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
