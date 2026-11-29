<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('alumni/jobs') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Job board</a>
<div class="mb-6 flex items-end justify-between"><h2 class="page-title">My job posts</h2><a href="<?= site_url('alumni/jobs/new') ?>" class="btn-primary"><?= icon('plus') ?>Post a job</a></div>
<?php if (! $rows): ?>
    <?= empty_state('building-store', 'Hiring at your company?', 'Share openings with fellow Northbridgers. The Alumni Office reviews each post first.', '<a href="' . site_url('alumni/jobs/new') . '" class="btn-primary">Post a job</a>') ?>
<?php else: ?>
    <ul class="card divide-y-[1.5px] divide-sand">
        <?php foreach ($rows as $j): ?>
            <li class="flex flex-wrap items-center gap-3 p-4">
                <div class="min-w-0 flex-1"><a href="<?= site_url('alumni/jobs/' . $j->id) ?>" class="font-medium hover:underline"><?= esc($j->title) ?></a><p class="text-sm text-stone-500"><?= esc($j->company) ?> · <?= esc(time_ago($j->created_at)) ?></p></div>
                <?= status_badge($j->status, $j->status === 'pending' ? 'In review' : null) ?>
                <?php if (in_array($j->status, ['pending', 'approved', 'rejected'], true)): ?>
                    <a href="<?= site_url("alumni/jobs/{$j->id}/edit") ?>" class="btn-ghost btn-sm"><?= icon('pencil') ?>Edit</a>
                    <form method="post" action="<?= site_url("alumni/jobs/{$j->id}/close") ?>"><?= csrf_field() ?><button class="btn btn-sm text-stone-600 hover:bg-cream-100" data-confirm="Close this post? It will disappear from the board."><?= icon('lock') ?>Close</button></form>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
<?= $this->endSection() ?>
