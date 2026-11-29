<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url("admin/events/{$e->id}/attendees.csv") ?>" class="btn-secondary btn-sm"><?= icon('download') ?>Attendees CSV</a>
<a href="<?= site_url("admin/events/{$e->id}/edit") ?>" class="btn-primary btn-sm"><?= icon('pencil') ?>Edit</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$counts = array_count_values(array_column($attendees, 'status'));
$going  = (int) ($counts['going'] ?? 0);
$ts     = strtotime($e->starts_at);
$days   = (int) floor((strtotime(date('Y-m-d', $ts)) - strtotime(date('Y-m-d'))) / 86400);
$pct    = $e->capacity ? min(100, (int) round($going / $e->capacity * 100)) : null;
$rsvpLabel = ['going' => 'Going', 'maybe' => 'Maybe', 'not_going' => 'Can\'t go'];
?>
<a href="<?= site_url('admin/events') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>All events</a>

<section class="enter pattern-navy relative overflow-hidden rounded-2xl bg-brand-800 text-white shadow-[var(--shadow-pop)]">
    <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-center sm:p-8">
        <div class="flex w-28 shrink-0 flex-col items-center rounded-2xl bg-white/10 py-4 text-center ring-1 ring-white/20 backdrop-blur">
            <span class="text-xs font-bold tracking-widest text-gold-300 uppercase"><?= date('M', $ts) ?></span>
            <span class="font-serif text-5xl leading-none font-semibold"><?= date('j', $ts) ?></span>
            <span class="mt-1 text-xs text-brand-200"><?= date('l', $ts) ?></span>
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <?= status_badge($e->status) ?>
                <?php if ($days >= 0): ?><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $days <= 7 ? 'bg-gold-500 text-brand-900' : 'bg-white/15 text-white' ?>"><?= $days === 0 ? 'Today' : ($days === 1 ? 'Tomorrow' : "In {$days} days") ?></span><?php else: ?><span class="rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-semibold">Past event</span><?php endif ?>
            </div>
            <h2 class="mt-3 font-serif text-3xl leading-tight font-semibold sm:text-4xl"><?= esc($e->title) ?></h2>
            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-brand-100">
                <span class="inline-flex items-center gap-1.5"><?= icon('clock', 'text-gold-300') ?><?= esc(date('F j, Y · g:i A', $ts)) ?><?= $e->ends_at ? ' – ' . esc(date('g:i A', strtotime($e->ends_at))) : '' ?></span>
                <span class="inline-flex items-center gap-1.5"><?= icon('map-pin', 'text-gold-300') ?><?= esc($e->venue) ?></span>
            </div>
        </div>
    </div>
</section>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="card lg:col-span-2">
        <div class="flex items-center gap-2 border-b-[1.5px] border-sand px-6 py-4"><?= icon('info-circle', 'text-lg text-gold-600') ?><h3 class="section-title">About this event</h3></div>
        <div class="p-6 text-[15px] leading-relaxed whitespace-pre-line text-[#3a4455]"><?= esc($e->description) ?></div>
    </section>
    <aside class="card self-start p-6">
        <p class="text-sm font-semibold text-brand-900">Attendance</p>
        <div class="mt-4 flex items-center gap-5">
            <?php if ($pct !== null): ?>
                <?= progress_ring($pct, $pct >= 90 ? 'stroke-[#b4483e]' : ($pct >= 60 ? 'stroke-gold-500' : 'stroke-emerald-600'), 'h-28 w-28', 'full') ?>
            <?php else: ?>
                <div class="grid h-28 w-28 shrink-0 place-items-center rounded-full bg-emerald-50 text-center ring-[6px] ring-emerald-100"><span><span class="block font-serif text-3xl font-semibold text-emerald-700"><?= $going ?></span><span class="text-[10px] font-semibold tracking-wide text-emerald-700 uppercase">going</span></span></div>
            <?php endif ?>
            <div class="text-sm text-[#566173]">
                <p><span class="font-serif text-2xl font-semibold text-brand-900"><?= $going ?></span> going</p>
                <p><?= $e->capacity ? 'of ' . (int) $e->capacity . ' seats' : 'No seat limit' ?></p>
                <?php if ($pct !== null && $pct >= 90): ?><p class="mt-1 font-semibold text-[#8a2a24]">Almost full</p><?php endif ?>
            </div>
        </div>
        <div class="mt-5 grid grid-cols-3 gap-2 text-center">
            <div class="rounded-xl bg-emerald-50 py-3 ring-1 ring-emerald-200"><p class="font-serif text-xl font-semibold text-emerald-700"><?= $going ?></p><p class="text-[11px] font-semibold text-emerald-700">Going</p></div>
            <div class="rounded-xl bg-violet-50 py-3 ring-1 ring-violet-200"><p class="font-serif text-xl font-semibold text-violet-700"><?= (int) ($counts['maybe'] ?? 0) ?></p><p class="text-[11px] font-semibold text-violet-700">Maybe</p></div>
            <div class="rounded-xl bg-[#eef1f5] py-3 ring-1 ring-sand"><p class="font-serif text-xl font-semibold text-[#4d5869]"><?= (int) ($counts['not_going'] ?? 0) ?></p><p class="text-[11px] font-semibold text-[#4d5869]">Can't go</p></div>
        </div>
    </aside>
</div>

<div class="mt-8 mb-3 flex items-center justify-between gap-3">
    <h3 class="section-title">RSVPs <span class="ml-1 rounded-full bg-[#eef1f5] px-2 py-0.5 align-middle text-xs font-bold text-[#4d5869]"><?= count($attendees) ?></span></h3>
</div>
<?php if (! $attendees): ?>
    <?= empty_state('users', 'No RSVPs yet', 'Share the event in an announcement to get the word out.') ?>
<?php else: ?>
    <div class="table-wrap overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Program</th><th>Batch</th><th>RSVP</th><th>Updated</th></tr></thead>
            <tbody>
                <?php foreach ($attendees as $a): ?>
                    <tr>
                        <td><a href="<?= site_url('admin/alumni/' . $a->alumni_id) ?>" class="flex items-center gap-3 font-medium text-brand-900 hover:underline"><?= initials_avatar($a->first_name, $a->last_name, 'h-8 w-8 text-xs') ?><?= esc("{$a->last_name}, {$a->first_name}") ?></a></td>
                        <td><?= esc($a->program) ?></td><td><?= esc($a->batch_year) ?></td>
                        <td><?= status_badge($a->status, $rsvpLabel[$a->status]) ?></td>
                        <td class="text-[#6b7585]"><?= esc(time_ago($a->updated_at)) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
