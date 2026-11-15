<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php $rsvpLabel = ['going' => 'You\'re going', 'maybe' => 'Maybe', 'not_going' => 'Not going']; ?>
<div class="mb-6"><p class="eyebrow">Community</p><h2 class="page-title mt-1">Events and news</h2></div>

<div class="grid gap-8 lg:grid-cols-[1fr_22rem]">
    <div>
        <h3 class="section-title mb-3">Upcoming</h3>
        <?php if (! $upcoming): ?>
            <?= empty_state('calendar', 'Nothing scheduled yet', 'Homecomings, career talks and reunions will show up here.') ?>
        <?php endif ?>
        <div class="space-y-3">
            <?php foreach ($upcoming as $e): ?>
                <a href="<?= site_url('alumni/events/' . $e->id) ?>" class="card flex items-center gap-4 p-4 hover:border-brand-200">
                    <?= view('partials/date_tile', ['date' => $e->starts_at]) ?>
                    <div class="min-w-0 flex-1">
                        <p class="font-serif text-lg font-semibold text-brand-900 <?= $e->status === 'cancelled' ? 'line-through opacity-60' : '' ?>"><?= esc($e->title) ?></p>
                        <p class="truncate text-sm text-stone-500"><?= esc(date('D, g:i A', strtotime($e->starts_at))) ?> · <?= esc($e->venue) ?></p>
                        <p class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                            <?php if ($e->status === 'cancelled'): ?><?= status_badge('cancelled') ?>
                            <?php elseif ($e->my_rsvp): ?><?= status_badge($e->my_rsvp, $rsvpLabel[$e->my_rsvp]) ?><?php endif ?>
                            <span class="text-stone-500"><?= icon('users') ?> <?= (int) $e->going ?> going<?= $e->capacity ? ' · ' . max(0, $e->capacity - $e->going) . ' seats left' : '' ?></span>
                        </p>
                    </div>
                    <?= icon('chevron-right', 'text-stone-300') ?>
                </a>
            <?php endforeach ?>
        </div>

        <?php if ($past): ?>
            <h3 class="section-title mt-8 mb-3">Recent</h3>
            <div class="grid gap-3 sm:grid-cols-2">
                <?php foreach ($past as $e): ?>
                    <a href="<?= site_url('alumni/events/' . $e->id) ?>" class="card flex items-center gap-3 p-3 opacity-80 hover:opacity-100">
                        <?= view('partials/date_tile', ['date' => $e->starts_at, 'dark' => false]) ?>
                        <span class="min-w-0"><span class="block truncate text-sm font-medium"><?= esc($e->title) ?></span><span class="text-xs text-stone-500"><?= (int) $e->going ?> attended</span></span>
                    </a>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>

    <aside>
        <h3 class="section-title mb-3">Announcements</h3>
        <?php if (! $announcements): ?><p class="muted">No announcements yet.</p><?php endif ?>
        <div class="space-y-3">
            <?php foreach ($announcements as $a): ?>
                <a href="<?= site_url('alumni/announcements/' . $a->id) ?>" class="card block p-4 hover:border-brand-200">
                    <p class="flex items-center gap-2 text-xs text-stone-500"><?= $a->is_pinned ? icon('pin', 'text-gold-600') : '' ?><?= esc(date('M j, Y', strtotime($a->published_at))) ?></p>
                    <p class="mt-1 font-medium text-brand-900"><?= esc($a->title) ?></p>
                    <p class="mt-1 line-clamp-2 text-sm text-stone-600"><?= esc($a->body) ?></p>
                </a>
            <?php endforeach ?>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
