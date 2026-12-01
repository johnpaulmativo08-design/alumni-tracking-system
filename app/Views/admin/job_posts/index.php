<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/job-posts/new') ?>" class="btn-primary"><?= icon('plus') ?>Post a job</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$labels = ['pending' => 'In review', 'approved' => 'Live', 'rejected' => 'Not approved', 'closed' => 'Closed'];
$tiles  = ['bg-brand-700 text-white', 'bg-gold-500 text-brand-900', 'bg-emerald-600 text-white', 'bg-violet-600 text-white', 'bg-[#b4483e] text-white', 'bg-brand-400 text-white'];
?>
<?php if (! $rows): ?>
    <?= empty_state('briefcase', 'Share an opening with alumni', 'Know a company that is hiring? Post it here and it appears on the alumni job board.', '<a href="' . site_url('admin/job-posts/new') . '" class="btn-primary">' . icon('plus') . 'Post a job</a>') ?>
<?php else: ?>
    <div class="grid gap-4 lg:grid-cols-2">
        <?php foreach ($rows as $i => $j): ?>
            <article class="enter card flex flex-col p-5" style="animation-delay: <?= min($i, 8) * 40 ?>ms">
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl font-serif text-xl font-semibold <?= $tiles[crc32((string) $j->company) % count($tiles)] ?>"><?= esc(mb_strtoupper(mb_substr(trim((string) $j->company), 0, 1))) ?></span>
                    <div class="min-w-0 flex-1"><p class="font-serif text-lg leading-snug font-semibold text-brand-900"><?= esc($j->title) ?></p><p class="text-sm text-[#4d5869]"><?= esc($j->company) ?> · <?= esc($j->location) ?> · <?= esc($types[$j->employment_type]) ?></p></div>
                    <?= status_badge($j->status, $labels[$j->status] ?? null) ?>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-2 border-t-[1.5px] border-sand pt-3 text-xs text-[#6b7585]">
                    <span>Posted <?= esc(time_ago($j->created_at)) ?> · shown until <?= esc(date('M j, Y', strtotime($j->expires_at))) ?></span>
                    <span class="ml-auto flex gap-2">
                        <a href="<?= site_url("admin/job-posts/{$j->id}/edit") ?>" class="btn-secondary btn-sm"><?= icon('pencil') ?>Edit</a>
                        <?php if ($j->status !== 'closed'): ?><form method="post" action="<?= site_url("admin/job-posts/{$j->id}/close") ?>"><?= csrf_field() ?><button class="btn-ghost btn-sm" data-confirm="Take this post off the job board?"><?= icon('lock') ?>Close</button></form><?php endif ?>
                    </span>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
