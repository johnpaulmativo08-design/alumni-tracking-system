<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/announcements/new') ?>" class="btn-primary"><?= icon('plus') ?>New announcement</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if (! $rows): ?>
    <?= empty_state('speakerphone', 'Share news with alumni', 'Announcements appear on every alumnus\' home page.', '<a href="' . site_url('admin/announcements/new') . '" class="btn-primary">Write announcement</a>') ?>
<?php else: ?>
    <div class="grid gap-4 md:grid-cols-2">
        <?php foreach ($rows as $a): ?>
            <?php $state = ! $a->published_at ? 'draft' : ($a->published_at > date('Y-m-d H:i:s') ? 'pending' : 'published'); ?>
            <article class="card-pad flex flex-col">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <?= status_badge($state, ['draft' => 'Draft', 'pending' => 'Scheduled', 'published' => 'Published'][$state]) ?>
                    <?php if ($a->is_pinned): ?><span class="badge-gold"><?= icon('pin') ?>Pinned</span><?php endif ?>
                    <span class="badge-gray"><?= esc(['all' => 'Everyone', 'alumni' => 'Alumni', 'staff' => 'Staff'][$a->audience]) ?></span>
                    <span class="ml-auto text-stone-500"><?= $a->published_at ? esc(date('M j, Y g:i A', strtotime($a->published_at))) : '' ?></span>
                </div>
                <h3 class="mt-3 font-serif text-lg font-semibold text-brand-900"><?= esc($a->title) ?></h3>
                <p class="mt-1 line-clamp-3 flex-1 text-sm text-stone-600"><?= esc($a->body) ?></p>
                <div class="mt-4 flex gap-2">
                    <a href="<?= site_url("admin/announcements/{$a->id}/edit") ?>" class="btn-secondary btn-sm"><?= icon('pencil') ?>Edit</a>
                    <form method="post" action="<?= site_url("admin/announcements/{$a->id}/delete") ?>"><?= csrf_field() ?><button class="btn btn-sm text-red-700 hover:bg-red-50" data-confirm="Delete this announcement?"><?= icon('trash') ?>Delete</button></form>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
