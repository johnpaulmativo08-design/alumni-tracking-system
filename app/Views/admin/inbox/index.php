<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $topics = \App\Controllers\Admin\Inbox::TOPICS; ?>
<div class="mb-5 flex flex-wrap gap-1 border-b-[1.5px] border-sand">
    <?php foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'all' => 'All'] as $k => $l): ?>
        <a href="<?= site_url('admin/inbox?status=' . $k) ?>" class="tab <?= $status === $k ? 'tab-active' : '' ?>"><?= $l ?><?php if ($k !== 'all'): ?> <span class="badge-gray ml-1 !px-1.5"><?= (int) ($counts[$k] ?? 0) ?></span><?php endif ?></a>
    <?php endforeach ?>
</div>
<?php if (! $rows): ?>
    <?= empty_state('inbox', 'Inbox zero', 'Messages from the public Contact page appear here.') ?>
<?php else: ?>
    <ul class="overflow-hidden rounded-xl border-[1.5px] border-sand bg-white">
        <?php foreach ($rows as $m): ?>
            <li class="border-b-[1.5px] border-sand last:border-0">
                <a href="<?= site_url('admin/inbox/' . $m->id) ?>" class="flex items-start gap-4 px-5 py-4 transition hover:bg-brand-50">
                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full <?= $m->status === 'new' ? 'bg-brand-500' : 'bg-transparent' ?>"></span>
                    <span class="min-w-0 flex-1"><span class="flex flex-wrap items-center gap-2"><span class="<?= $m->status === 'new' ? 'font-semibold' : '' ?> text-brand-900"><?= esc($m->name) ?></span><span class="badge-gray"><?= esc($topics[$m->topic]) ?></span><?= $m->status === 'replied' ? '<span class="badge-green">Replied</span>' : '' ?></span><span class="mt-0.5 block truncate text-sm text-[#566173]"><?= esc($m->message) ?></span></span>
                    <span class="shrink-0 text-xs text-[#6b7585]"><?= esc(time_ago($m->created_at)) ?></span>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
<?= $this->endSection() ?>
