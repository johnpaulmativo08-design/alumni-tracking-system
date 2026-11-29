<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php $iconFor = ['verification' => 'circle-check', 'document' => 'file-certificate', 'event' => 'calendar-event', 'survey' => 'clipboard-check', 'job' => 'briefcase', 'broadcast' => 'speakerphone', 'community' => 'messages']; ?>
<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <h1 class="page-title">Notifications</h1>
        <?php if (array_filter($items, static fn ($n) => ! $n->read_at)): ?>
            <form method="post" action="<?= site_url('alumni/notifications/read-all') ?>"><?= csrf_field() ?><button class="btn-secondary btn-sm"><?= icon('checks') ?>Mark all as read</button></form>
        <?php endif ?>
    </div>
    <?php if (! $items): ?>
        <?= empty_state('bell', 'Nothing yet', 'Updates about your account, requests, events and surveys will appear here.') ?>
    <?php else: ?>
        <ul class="overflow-hidden rounded-xl border-[1.5px] border-sand bg-white">
            <?php foreach ($items as $n): ?>
                <li class="border-b-[1.5px] border-sand last:border-0">
                    <a href="<?= site_url('alumni/notifications/' . $n->id) ?>" class="flex items-start gap-4 px-5 py-4 transition hover:bg-brand-50 <?= $n->read_at ? '' : 'bg-brand-50/50' ?>">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full <?= $n->read_at ? 'bg-cream-100 text-[#6b7585]' : 'bg-brand-800 text-gold-300' ?>"><?= icon($iconFor[$n->type] ?? 'bell', 'text-lg') ?></span>
                        <span class="min-w-0 flex-1">
                            <span class="block <?= $n->read_at ? 'text-[#3a4455]' : 'font-semibold text-brand-900' ?>"><?= esc($n->title) ?></span>
                            <?php if ($n->body): ?><span class="mt-0.5 block text-sm text-[#566173]"><?= esc($n->body) ?></span><?php endif ?>
                            <span class="mt-1 block text-xs text-[#6b7585]"><?= esc(time_ago($n->created_at)) ?></span>
                        </span>
                        <?php if (! $n->read_at): ?><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand-500" aria-label="Unread"></span><?php endif ?>
                    </a>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
