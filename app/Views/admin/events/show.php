<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url("admin/events/{$e->id}/attendees.csv") ?>" class="btn-secondary btn-sm"><?= icon('download') ?>Attendees CSV</a>
<a href="<?= site_url("admin/events/{$e->id}/edit") ?>" class="btn-primary btn-sm"><?= icon('pencil') ?>Edit</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $counts = array_count_values(array_column($attendees, 'status')); ?>
<a href="<?= site_url('admin/events') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>All events</a>
<div class="grid gap-6 lg:grid-cols-3">
    <section class="card-pad lg:col-span-2">
        <div class="flex items-start gap-4">
            <?= view('partials/date_tile', ['date' => $e->starts_at]) ?>
            <div>
                <?= status_badge($e->status) ?>
                <p class="mt-2 text-sm text-stone-600"><?= icon('clock') ?> <?= esc(date('l, F j, Y · g:i A', strtotime($e->starts_at))) ?><?= $e->ends_at ? ' – ' . esc(date('g:i A', strtotime($e->ends_at))) : '' ?></p>
                <p class="text-sm text-stone-600"><?= icon('map-pin') ?> <?= esc($e->venue) ?></p>
            </div>
        </div>
        <div class="mt-5 text-sm leading-relaxed whitespace-pre-line text-stone-700"><?= esc($e->description) ?></div>
    </section>
    <aside class="grid grid-cols-3 gap-3 self-start lg:grid-cols-1">
        <div class="stat"><p class="stat-label"><?= icon('circle-check', 'text-emerald-600') ?>Going</p><p class="stat-value"><?= (int) ($counts['going'] ?? 0) ?><?= $e->capacity ? '<span class="text-base text-stone-400"> / ' . (int) $e->capacity . '</span>' : '' ?></p></div>
        <div class="stat"><p class="stat-label"><?= icon('help', 'text-gold-600') ?>Maybe</p><p class="stat-value"><?= (int) ($counts['maybe'] ?? 0) ?></p></div>
        <div class="stat"><p class="stat-label"><?= icon('x', 'text-stone-400') ?>Can't go</p><p class="stat-value"><?= (int) ($counts['not_going'] ?? 0) ?></p></div>
    </aside>
</div>
<h3 class="section-title mt-8 mb-3">RSVPs</h3>
<?php if (! $attendees): ?>
    <?= empty_state('users', 'No RSVPs yet', 'Share the event in an announcement to get the word out.') ?>
<?php else: ?>
    <div class="table-wrap overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Program</th><th>Batch</th><th>RSVP</th><th>Updated</th></tr></thead>
            <tbody>
                <?php foreach ($attendees as $a): ?>
                    <tr>
                        <td><a href="<?= site_url('admin/alumni/' . $a->alumni_id) ?>" class="font-medium hover:underline"><?= esc("{$a->last_name}, {$a->first_name}") ?></a></td>
                        <td><?= esc($a->program) ?></td><td><?= esc($a->batch_year) ?></td>
                        <td><?= status_badge($a->status, ['going' => 'Going', 'maybe' => 'Maybe', 'not_going' => 'Can\'t go'][$a->status]) ?></td>
                        <td class="text-stone-500"><?= esc(time_ago($a->updated_at)) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
