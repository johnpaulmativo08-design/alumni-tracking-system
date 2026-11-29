<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/events/new') ?>" class="btn-primary"><?= icon('plus') ?>New event</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-5 flex gap-1 border-b-[1.5px] border-sand">
    <a href="<?= site_url('admin/events') ?>" class="tab <?= $when === 'upcoming' ? 'tab-active' : '' ?>"><?= icon('calendar-event') ?>Upcoming</a>
    <a href="<?= site_url('admin/events?when=past') ?>" class="tab <?= $when === 'past' ? 'tab-active' : '' ?>"><?= icon('history') ?>Past</a>
</div>
<?php if (! $rows): ?>
    <?= empty_state('calendar-plus', $when === 'past' ? 'No past events' : 'Plan your next gathering', 'Homecomings, career talks and batch reunions bring alumni back.', $when === 'past' ? '' : '<a href="' . site_url('admin/events/new') . '" class="btn-primary">Create event</a>') ?>
<?php else: ?>
    <div class="space-y-3">
        <?php foreach ($rows as $e): ?>
            <?php $pct = $e->capacity ? min(100, round($e->going / $e->capacity * 100)) : null; ?>
            <a href="<?= site_url('admin/events/' . $e->id) ?>" class="card flex flex-wrap items-center gap-4 p-4 hover:border-brand-200">
                <?= view('partials/date_tile', ['date' => $e->starts_at, 'dark' => $when === 'upcoming']) ?>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2"><p class="font-serif text-lg font-semibold text-brand-900"><?= esc($e->title) ?></p><?= status_badge($e->status) ?></div>
                    <p class="mt-0.5 flex flex-wrap gap-x-4 text-sm text-stone-500"><span><?= icon('clock') ?> <?= esc(date('D, g:i A', strtotime($e->starts_at))) ?></span><span><?= icon('map-pin') ?> <?= esc($e->venue) ?></span></p>
                </div>
                <div class="w-40 text-right">
                    <p class="text-sm"><span class="font-serif text-xl font-semibold text-brand-900"><?= (int) $e->going ?></span> <span class="text-stone-500">going<?= $e->capacity ? ' / ' . (int) $e->capacity : '' ?></span></p>
                    <?php if ($pct !== null): ?><div class="mt-1 h-1.5 rounded-full bg-cream-100"><div class="h-full rounded-full <?= $pct >= 90 ? 'bg-red-500' : 'bg-brand-500' ?>" style="width: <?= $pct ?>%"></div></div><?php endif ?>
                    <?php if ($e->maybe): ?><p class="mt-1 text-xs text-stone-400"><?= (int) $e->maybe ?> maybe</p><?php endif ?>
                </div>
            </a>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
