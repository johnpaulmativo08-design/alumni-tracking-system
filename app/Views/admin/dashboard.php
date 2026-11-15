<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$hour  = (int) date('G');
$greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$user  = auth()->user();
$name  = $user->username ?? strstr((string) $user->email, '@', true);
?>
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="eyebrow"><?= esc(date('l, F j')) ?></p>
        <h2 class="page-title mt-1"><?= esc($greet) ?>, <?= esc(ucfirst($name)) ?></h2>
        <p class="muted mt-1 flex items-center gap-1.5"><?= icon('building') ?><?= esc($scopeLabel) ?></p>
    </div>
    <?php if ($user->can('reports.view')): ?><a href="<?= site_url('admin/reports') ?>" class="btn-secondary"><?= icon('chart-bar') ?>Open reports</a><?php endif ?>
</div>

<?php if ($todos): ?>
<?php $open = array_filter($todos, static fn ($t) => $t[2] > 0); ?>
<section class="mb-6" aria-labelledby="todo-title">
    <div class="mb-3 flex items-end justify-between">
        <div><p class="eyebrow">Start here</p><h3 id="todo-title" class="section-title mt-1"><?= $open ? 'Your to-do' : 'You\'re all caught up' ?></h3></div>
        <?php if ($open): ?><p class="text-sm text-stone-500"><?= count($open) ?> item<?= count($open) > 1 ? 's' : '' ?> need you</p><?php endif ?>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($todos as [$ic, $label, $n, $unit, $url, $cta]): ?>
            <a href="<?= site_url($url) ?>" class="card group flex items-center gap-4 p-4 <?= $n ? '' : 'opacity-70' ?>">
                <span class="relative grid h-12 w-12 shrink-0 place-items-center rounded-xl <?= $n ? 'bg-gold-50 text-gold-600' : 'bg-emerald-50 text-emerald-700' ?>">
                    <?= icon($n ? $ic : 'circle-check', 'text-2xl') ?>
                    <?php if ($n): ?><span class="absolute -top-1.5 -right-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-gold-500 px-1 text-[11px] font-bold text-white"><?= $n > 99 ? '99+' : $n ?></span><?php endif ?>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-brand-900"><?= esc($label) ?></span>
                    <span class="text-xs text-stone-500"><?= $n ? number_format($n) . ' ' . esc($unit) : 'Nothing waiting' ?></span>
                </span>
                <?php if ($n): ?><span class="btn-primary btn-sm shrink-0"><?= esc($cta) ?><?= icon('arrow-right') ?></span><?php endif ?>
            </a>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($stats as $i => [$ic, $label, $value, $hint]): ?>
        <div class="stat <?= $i === 0 ? '!bg-brand-800 !border-brand-800 text-white' : '' ?>">
            <p class="stat-label <?= $i === 0 ? '!text-brand-200' : '' ?>"><?= icon($ic, 'text-lg ' . ($i === 0 ? 'text-gold-300' : 'text-gold-600')) ?><?= esc($label) ?></p>
            <p class="stat-value <?= $i === 0 ? '!text-white' : '' ?>"><?= esc($value) ?></p>
            <p class="mt-1 text-xs <?= $i === 0 ? 'text-brand-200' : 'text-stone-500' ?>"><?= esc($hint) ?></p>
        </div>
    <?php endforeach ?>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <section class="card-pad xl:col-span-2">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="section-title">Employment rate by program</h3>
            <span class="badge-gray">Verified alumni, current status</span>
        </div>
        <div class="relative h-72"><canvas id="chart-programs" aria-label="Employment rate by program" role="img"></canvas></div>
    </section>
    <section class="card-pad">
        <h3 class="section-title mb-4">Current status</h3>
        <div class="relative mx-auto h-56 max-w-[16rem]"><canvas id="chart-status" aria-label="Current status of verified alumni" role="img"></canvas></div>
        <ul id="status-legend" class="mt-4 space-y-1.5 text-sm"></ul>
    </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <section class="card-pad xl:col-span-2">
        <h3 class="section-title mb-4">New sign-ups, last 12 months</h3>
        <div class="relative h-56"><canvas id="chart-signups" aria-label="Sign-ups per month" role="img"></canvas></div>
    </section>
    <section class="card-pad">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="section-title">Needs your attention</h3>
            <?php if ($recentPending): ?><a href="<?= site_url('admin/alumni?status=pending') ?>" class="text-sm font-medium text-brand-700 hover:underline">View all</a><?php endif ?>
        </div>
        <?php if ($recentPending): ?>
            <ul class="divide-y divide-cream-100">
                <?php foreach ($recentPending as $p): ?>
                    <li><a href="<?= site_url('admin/alumni/' . $p->id) ?>" class="flex items-center gap-3 py-2.5 hover:text-brand-800">
                        <?= initials_avatar($p->first_name, $p->last_name, 'h-9 w-9 text-xs') ?>
                        <span class="min-w-0 flex-1"><span class="block truncate text-sm font-medium"><?= esc("{$p->first_name} {$p->last_name}") ?></span><span class="block text-xs text-stone-500"><?= esc($p->code) ?> · signed up <?= esc(time_ago($p->created_at)) ?></span></span>
                        <?= icon('chevron-right', 'text-stone-400') ?>
                    </a></li>
                <?php endforeach ?>
            </ul>
        <?php else: ?>
            <?= empty_state('mood-smile', 'All caught up', 'No accounts are waiting for you right now.') ?>
        <?php endif ?>
        <?php if ($upcoming): ?>
            <h4 class="mt-5 mb-2 text-sm font-semibold text-stone-700">Upcoming events</h4>
            <ul class="space-y-2">
                <?php foreach ($upcoming as $ev): ?>
                    <li class="flex items-center gap-3 text-sm">
                        <span class="grid w-11 shrink-0 rounded-lg bg-gold-50 py-1 text-center leading-tight ring-1 ring-gold-200"><span class="text-[10px] text-gold-700 uppercase"><?= date('M', strtotime($ev->starts_at)) ?></span><span class="font-serif text-base font-semibold text-brand-900"><?= date('j', strtotime($ev->starts_at)) ?></span></span>
                        <span class="truncate"><?= esc($ev->title) ?></span>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(() => {
    const navy = '#272d3c', gold = '#c27a48', grid = '#eceef4';
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
    Chart.defaults.color = '#78716c';

    const programs = <?= json_encode(array_map(static fn ($r) => ['code' => $r['code'], 'rate' => $r['total'] ? round($r['working'] / $r['total'] * 100, 1) : 0, 'n' => (int) $r['total']], $byProgram)) ?>;
    programs.sort((a, b) => b.rate - a.rate);
    new Chart(document.getElementById('chart-programs'), {
        type: 'bar',
        data: { labels: programs.map(p => p.code), datasets: [{ data: programs.map(p => p.rate), backgroundColor: programs.map((p, i) => i < 3 ? gold : navy), borderRadius: 6, maxBarThickness: 34 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => `${c.raw}% employed (${programs[c.dataIndex].n} alumni)` } } },
            scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' }, grid: { color: grid } }, x: { grid: { display: false } } } },
    });

    const months = <?= json_encode($months) ?>;
    new Chart(document.getElementById('chart-signups'), {
        type: 'line',
        data: { labels: Object.keys(months).map(m => new Date(m + '-01').toLocaleString('en', { month: 'short' })), datasets: [{ data: Object.values(months), borderColor: navy, backgroundColor: 'rgba(194,122,72,.16)', fill: true, tension: .35, pointBackgroundColor: gold, pointRadius: 3 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: grid }, ticks: { precision: 0 } }, x: { grid: { display: false } } } },
    });

    const labels = { employed: 'Employed', self_employed: 'Self-employed', unemployed: 'Looking for work', further_studies: 'Further studies', not_seeking: 'Not seeking work' };
    const colors = { employed: navy, self_employed: '#4f6ea6', unemployed: gold, further_studies: '#047857', not_seeking: '#d6d3d1' };
    const mix = <?= json_encode($statusMix) ?>;
    const keys = Object.keys(labels).filter(k => mix[k]);
    const total = keys.reduce((s, k) => s + Number(mix[k]), 0);
    new Chart(document.getElementById('chart-status'), {
        type: 'doughnut',
        data: { labels: keys.map(k => labels[k]), datasets: [{ data: keys.map(k => mix[k]), backgroundColor: keys.map(k => colors[k]), borderColor: '#fff', borderWidth: 2 }] },
        options: { cutout: '68%', plugins: { legend: { display: false } } },
    });
    document.getElementById('status-legend').innerHTML = keys.map(k =>
        `<li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full" style="background:${colors[k]}"></span><span class="flex-1">${labels[k]}</span><span class="font-medium">${Math.round(mix[k] / total * 100)}%</span></li>`).join('');
})();
</script>
<?= $this->endSection() ?>
