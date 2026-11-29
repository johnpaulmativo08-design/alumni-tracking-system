<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/events/new') ?>" class="btn-primary"><?= icon('plus') ?>New event</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?= pill_tabs([
    [site_url('admin/events'), 'Upcoming', 'calendar-event', null, $when === 'upcoming'],
    [site_url('admin/events?when=past'), 'Past', 'history', null, $when === 'past'],
], 'Event period') ?>
<?php if (! $rows): ?>
    <?= empty_state('calendar-plus', $when === 'past' ? 'No past events' : 'Plan your next gathering', 'Homecomings, career talks and batch reunions bring alumni back.', $when === 'past' ? '' : '<a href="' . site_url('admin/events/new') . '" class="btn-primary">Create event</a>') ?>
<?php else: ?>
    <?php
    $going = array_sum(array_map(static fn ($e) => (int) $e->going, $rows));
    $maybe = array_sum(array_map(static fn ($e) => (int) $e->maybe, $rows));
    $soon  = count(array_filter($rows, static fn ($e) => strtotime($e->starts_at) >= time() && strtotime($e->starts_at) <= strtotime('+30 days')));
    ?>
    <?= summary_strip($when === 'upcoming' ? [
        ['calendar-event', count($rows), 'Upcoming events', 'brand'],
        ['calendar-due', $soon, 'In the next 30 days', 'gold'],
        ['circle-check', number_format($going), 'Alumni going', 'green'],
        ['help', number_format($maybe), 'Maybe', 'violet'],
    ] : [
        ['history', count($rows), 'Past events', 'brand'],
        ['circle-check', number_format($going), 'Total attendance (going)', 'green'],
        ['help', number_format($maybe), 'Maybe', 'violet'],
    ]) ?>
    <div class="grid gap-5 lg:grid-cols-2">
        <?php foreach ($rows as $i => $e): ?>
            <?php
            $ts   = strtotime($e->starts_at);
            $pct  = $e->capacity ? min(100, (int) round($e->going / $e->capacity * 100)) : null;
            $days = (int) floor((strtotime(date('Y-m-d', $ts)) - strtotime(date('Y-m-d'))) / 86400);
            $up   = $when === 'upcoming';
            ?>
            <a href="<?= site_url('admin/events/' . $e->id) ?>" class="enter card group flex overflow-hidden transition duration-300 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[var(--shadow-pop)] motion-reduce:hover:translate-y-0" style="animation-delay: <?= min($i, 6) * 50 ?>ms">
                <div class="relative flex w-28 shrink-0 flex-col items-center justify-center gap-0.5 py-5 text-center <?= $up ? 'pattern-navy bg-brand-800 text-white' : 'bg-[#eef1f5] text-brand-900' ?>">
                    <span class="text-xs font-bold tracking-widest uppercase <?= $up ? 'text-gold-300' : 'text-[#6b7585]' ?>"><?= date('M', $ts) ?></span>
                    <span class="font-serif text-4xl leading-none font-semibold"><?= date('j', $ts) ?></span>
                    <span class="text-xs <?= $up ? 'text-brand-200' : 'text-[#6b7585]' ?>"><?= date('D · Y', $ts) ?></span>
                    <?php if ($up): ?><span class="mt-2 rounded-full px-2 py-0.5 text-[11px] font-semibold <?= $days <= 7 ? 'bg-gold-500 text-brand-900' : 'bg-white/15 text-white' ?>"><?= $days <= 0 ? 'Today' : ($days === 1 ? 'Tomorrow' : "In {$days} days") ?></span><?php endif ?>
                </div>
                <div class="flex min-w-0 flex-1 flex-col border-l-2 border-dashed border-sand p-5">
                    <div class="flex items-start justify-between gap-2"><p class="font-serif text-lg leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($e->title) ?></p><?= status_badge($e->status) ?></div>
                    <p class="mt-2 flex items-center gap-1.5 text-sm text-[#566173]"><?= icon('clock') ?><?= esc(date('g:i A', $ts)) ?></p>
                    <p class="mt-1 flex items-center gap-1.5 text-sm text-[#566173]"><?= icon('map-pin') ?><span class="truncate"><?= esc($e->venue) ?></span></p>
                    <div class="mt-auto pt-4">
                        <div class="flex items-baseline justify-between text-sm">
                            <span><span class="font-serif text-xl font-semibold text-brand-900"><?= (int) $e->going ?></span> <span class="text-[#6b7585]">going<?= $e->capacity ? ' of ' . (int) $e->capacity : '' ?></span></span>
                            <?php if ($e->maybe): ?><span class="text-xs font-medium text-violet-700"><?= (int) $e->maybe ?> maybe</span><?php endif ?>
                        </div>
                        <?php if ($pct !== null): ?>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-[#e8ecf2]"><div class="h-full rounded-full <?= $pct >= 90 ? 'bg-[#b4483e]' : ($pct >= 60 ? 'bg-gold-500' : 'bg-emerald-600') ?>" style="width: <?= $pct ?>%"></div></div>
                            <?php if ($pct >= 90): ?><p class="mt-1 text-xs font-semibold text-[#8a2a24]">Almost full</p><?php endif ?>
                        <?php else: ?><p class="mt-1 text-xs text-[#6b7585]">No capacity limit</p><?php endif ?>
                    </div>
                </div>
            </a>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
