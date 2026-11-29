<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$hour  = (int) date('G');
$greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$user  = auth()->user();
$name  = $user->username ?? strstr((string) $user->email, '@', true);
$now   = array_values(array_filter($todos, static fn ($t) => $t[2] > 0 && in_array($t[1], $urgentLabels, true)));
$radar = array_values(array_filter($todos, static fn ($t) => ! ($t[2] > 0 && in_array($t[1], $urgentLabels, true))));
usort($now, static fn ($a, $b) => array_search($a[1], $urgentLabels, true) <=> array_search($b[1], $urgentLabels, true));
[$s0, $s1, $s2, $s3] = $stats;
?>

<!-- Institutional masthead -->
<section class="photo relative -mx-4 -mt-6 overflow-hidden sm:-mx-8 sm:-mt-8">
    <img src="<?= campus_img('hall') ?>" alt="" class="absolute inset-0 opacity-60">
    <div class="absolute inset-0 bg-gradient-to-r from-brand-900 via-brand-900/95 to-brand-900/40"></div>
    <?php if (is_placeholder_img('hall')): ?><span class="placeholder-note">Illustration — replace with campus photo</span><?php endif ?>
    <div class="relative z-[1] px-4 py-9 text-white sm:px-8">
        <p class="eyebrow !text-gold-300">Alumni Relations Office · <?= esc(date('l, F j')) ?></p>
        <h1 class="mt-3 font-serif text-3xl font-semibold sm:text-[2.6rem]"><?= esc($greet) ?>, <?= esc(ucfirst($name)) ?>.</h1>
        <p class="mt-2 max-w-2xl text-brand-100">Manage Northbridge's alumni community — graduate records, engagement, tracer studies and institutional activities. <span class="text-brand-200">Showing <?= esc($scopeLabel) ?>.</span></p>
        <div class="mt-6 flex flex-wrap gap-2">
            <?php if ($user->can('alumni.verify')): ?><a href="<?= site_url('admin/alumni?status=pending') ?>" class="btn-gold"><?= icon('user-check') ?>Review registrations</a><?php endif ?>
            <?php if ($user->can('surveys.manage')): ?><a href="<?= site_url('admin/surveys/new') ?>" class="btn-light"><?= icon('clipboard-list') ?>New tracer survey</a><?php endif ?>
            <?php if ($user->can('announcements.manage')): ?><a href="<?= site_url('admin/announcements/new') ?>" class="btn-light"><?= icon('speakerphone') ?>Post announcement</a><?php endif ?>
            <?php if ($user->can('reports.view')): ?><a href="<?= site_url('admin/reports') ?>" class="btn-light"><?= icon('chart-bar') ?>Reports</a><?php endif ?>
        </div>
    </div>
</section>

<!-- Tasks: needs action now + on your radar -->
<?php if ($todos): ?>
<section class="mt-8 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
    <div>
        <div class="mb-3 flex items-end justify-between"><div><p class="eyebrow">Start here</p><h2 class="section-title mt-1"><?= $now ? 'Needs action now' : 'You\'re all caught up' ?></h2></div><?php if ($now): ?><span class="text-sm text-[#566173]"><?= count($now) ?> task<?= count($now) > 1 ? 's' : '' ?> waiting on you</span><?php endif ?></div>
        <?php if ($now): ?>
            <ol class="overflow-hidden rounded-xl border-[1.5px] border-sand bg-white">
                <?php foreach ($now as $i => [$ic, $label, $n, $unit, $url, $cta]): ?>
                    <li class="border-b-[1.5px] border-sand last:border-0">
                        <a href="<?= site_url($url) ?>" class="group relative flex items-center gap-4 py-4 pr-4 pl-5 transition hover:bg-brand-50">
                            <span class="absolute inset-y-0 left-0 w-1 <?= $i === 0 ? 'bg-[#9b2c2c]' : 'bg-gold-400' ?>"></span>
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg <?= $i === 0 ? 'bg-[#f8e7e5] text-[#9b2c2c]' : 'bg-brand-50 text-gold-700' ?>"><?= icon($ic, 'text-xl') ?></span>
                            <span class="min-w-0 flex-1"><span class="block font-semibold text-brand-900"><?= esc($label) ?></span><span class="text-sm text-[#566173]"><?= number_format($n) ?> <?= esc($unit) ?></span></span>
                            <span class="font-serif text-2xl font-semibold text-brand-900"><?= $n > 999 ? '999+' : number_format($n) ?></span>
                            <span class="btn-primary btn-sm"><?= esc($cta) ?><?= icon('arrow-right', 'transition group-hover:translate-x-0.5') ?></span>
                        </a>
                    </li>
                <?php endforeach ?>
            </ol>
        <?php else: ?>
            <div class="panel flex items-center gap-3"><?= icon('circle-check', 'text-2xl text-[#2f6b4f]') ?><p>Nothing is waiting for you. Enjoy the quiet.</p></div>
        <?php endif ?>
    </div>
    <div>
        <div class="mb-3"><p class="eyebrow">On your radar</p><h2 class="section-title mt-1">Coming up</h2></div>
        <ul class="space-y-2">
            <?php foreach ($radar as [$ic, $label, $n, $unit, $url]): ?>
                <li><a href="<?= site_url($url) ?>" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition hover:bg-white">
                    <?= icon($n ? $ic : 'circle-check', 'text-lg ' . ($n ? 'text-brand-600' : 'text-[#2f6b4f]')) ?>
                    <span class="flex-1 text-[#1e2735]"><?= esc($label) ?></span>
                    <span class="<?= $n ? 'badge-navy' : 'badge-gray' ?>"><?= $n ? number_format($n) . ' ' . esc($unit) : 'None' ?></span>
                </a></li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
<?php endif ?>

<!-- Institutional analytics band -->
<section class="mt-8 overflow-hidden rounded-xl border-[1.5px] border-sand bg-white">
    <div class="grid lg:grid-cols-[1.2fr_1fr_1fr_1fr]">
        <div class="pattern-navy p-6 text-white">
            <p class="text-xs font-semibold tracking-[0.16em] text-gold-300 uppercase">Graduate employment rate</p>
            <p class="mt-2 font-serif text-5xl font-semibold"><?= esc($s2[2]) ?></p>
            <p class="mt-1 text-sm text-brand-200">of verified alumni are employed or self-employed</p>
        </div>
        <?php foreach ([$s0, $s1, $s3] as [$ic, $label, $value, $hint]): ?>
            <div class="border-t-[1.5px] border-sand p-6 lg:border-t-0 lg:border-l">
                <p class="text-xs font-semibold tracking-[0.12em] text-[#6b7585] uppercase"><?= esc($label) ?></p>
                <p class="mt-2 font-serif text-4xl font-semibold text-brand-900"><?= esc($value) ?></p>
                <p class="mt-1 text-sm text-[#566173]"><?= esc($hint) ?></p>
            </div>
        <?php endforeach ?>
    </div>
</section>

<!-- Charts -->
<div class="mt-8 grid gap-6 xl:grid-cols-3">
    <section class="widget xl:col-span-2">
        <div class="widget-head"><div><h2 class="widget-title">Employment rate by program</h2><p class="text-xs text-[#6b7585]">Verified alumni · current status · top three highlighted in gold</p></div></div>
        <div class="widget-body"><div class="chart-box h-72"><canvas id="chart-programs" aria-label="Employment rate by program" role="img"></canvas></div></div>
        <?php if ($user->can('reports.view')): ?><div class="widget-foot"><a href="<?= site_url('admin/reports/employment') ?>" class="btn-secondary btn-sm">Full employment report</a></div><?php endif ?>
    </section>
    <section class="widget">
        <div class="widget-head"><h2 class="widget-title">Current status of alumni</h2></div>
        <div class="widget-body">
            <div class="chart-box relative mx-auto h-52 max-w-[14rem]"><canvas id="chart-status" aria-label="Current status of verified alumni" role="img"></canvas>
                <div class="pointer-events-none absolute inset-0 grid place-items-center text-center"><div><p class="font-serif text-2xl font-semibold text-brand-900"><?= number_format(array_sum($statusMix)) ?></p><p class="text-xs text-[#6b7585]">alumni</p></div></div></div>
            <ul id="status-legend" class="mt-4 space-y-1.5 text-sm"></ul>
        </div>
    </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <section class="widget xl:col-span-2">
        <div class="widget-head"><div><h2 class="widget-title">New registrations</h2><p class="text-xs text-[#6b7585]">Alumni sign-ups per month, last 12 months</p></div></div>
        <div class="widget-body"><div class="chart-box h-56"><canvas id="chart-signups" aria-label="Sign-ups per month" role="img"></canvas></div></div>
    </section>
    <section class="widget">
        <div class="widget-head"><h2 class="widget-title">Latest registrations</h2><?php if ($recentPending): ?><a href="<?= site_url('admin/alumni?status=pending') ?>" class="go !text-xs">All <?= icon('arrow-right') ?></a><?php endif ?></div>
        <div class="widget-body !py-2">
            <?php if ($recentPending): ?>
                <ul class="divide-y-[1.5px] divide-sand">
                    <?php foreach ($recentPending as $p): ?>
                        <li><a href="<?= site_url('admin/alumni/' . $p->id) ?>" class="group flex items-center gap-3 py-2.5">
                            <?= initials_avatar($p->first_name, $p->last_name, 'h-9 w-9 text-xs') ?>
                            <span class="min-w-0 flex-1"><span class="block truncate text-sm font-medium group-hover:underline"><?= esc("{$p->first_name} {$p->last_name}") ?></span><span class="block text-xs text-[#6b7585]"><?= esc($p->code) ?> · <?= esc(time_ago($p->created_at)) ?></span></span>
                            <span class="btn-secondary btn-sm">Review</span>
                        </a></li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p class="py-4 text-sm text-[#566173]">No registrations waiting.</p>
            <?php endif ?>
        </div>
        <?php if ($upcoming): ?>
            <div class="widget-foot !block">
                <p class="mb-2 text-xs font-semibold tracking-wide text-[#6b7585] uppercase">Upcoming events</p>
                <?php foreach ($upcoming as $ev): ?>
                    <a href="<?= site_url('admin/events/' . $ev->id) ?>" class="flex items-center gap-2 py-1 text-sm hover:underline"><?= icon('calendar-event', 'text-gold-600') ?><span class="w-14 shrink-0 text-[#6b7585]"><?= date('M j', strtotime($ev->starts_at)) ?></span><span class="truncate"><?= esc($ev->title) ?></span></a>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(() => {
    const navy = '#102440', navy2 = '#4f71a0', gold = '#b8903c', grid = '#e8ecf2';
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
    Chart.defaults.color = '#566173';
    Chart.defaults.animation = reduce ? false : { duration: 900, easing: 'easeOutQuart' };
    Object.assign(Chart.defaults.plugins.tooltip, { backgroundColor: '#0b1a30', titleFont: { family: 'Source Serif 4', size: 14, weight: '600' }, bodyFont: { size: 12 }, padding: 12, cornerRadius: 8, displayColors: false, caretSize: 6 });
    const ready = (id) => document.getElementById(id).closest('.chart-box').classList.add('is-ready');

    const programs = <?= json_encode(array_map(static fn ($r) => ['code' => $r['code'], 'rate' => $r['total'] ? round($r['working'] / $r['total'] * 100, 1) : 0, 'n' => (int) $r['total']], $byProgram)) ?>;
    programs.sort((a, b) => b.rate - a.rate);
    new Chart(document.getElementById('chart-programs'), {
        type: 'bar',
        data: { labels: programs.map(p => p.code), datasets: [{ data: programs.map(p => p.rate), backgroundColor: programs.map((p, i) => i < 3 ? gold : navy), hoverBackgroundColor: programs.map((p, i) => i < 3 ? '#cba453' : navy2), borderRadius: 5, maxBarThickness: 30 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { title: (c) => c[0].label, label: (c) => `${c.raw}% employed · ${programs[c.dataIndex].n} alumni` } } },
            scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%', stepSize: 25 }, grid: { color: grid }, border: { display: false } }, x: { grid: { display: false }, border: { color: '#d6dce5' } } } },
    });
    ready('chart-programs');

    const months = <?= json_encode($months) ?>;
    new Chart(document.getElementById('chart-signups'), {
        type: 'line',
        data: { labels: Object.keys(months).map(m => new Date(m + '-01').toLocaleString('en', { month: 'short', year: '2-digit' })), datasets: [{ data: Object.values(months), borderColor: navy, borderWidth: 2.5, backgroundColor: 'rgba(184,144,60,.14)', fill: true, tension: .35, pointBackgroundColor: '#fff', pointBorderColor: gold, pointBorderWidth: 2, pointRadius: 3.5, pointHoverRadius: 6 }] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => `${c.raw} new registration${c.raw === 1 ? '' : 's'}` } } },
            scales: { y: { beginAtZero: true, grid: { color: grid }, border: { display: false }, ticks: { precision: 0 } }, x: { grid: { display: false }, border: { color: '#d6dce5' } } } },
    });
    ready('chart-signups');

    const labels = { employed: 'Employed', self_employed: 'Self-employed', unemployed: 'Looking for work', further_studies: 'Further studies', not_seeking: 'Not seeking work' };
    const colors = { employed: navy, self_employed: navy2, unemployed: gold, further_studies: '#2f6b4f', not_seeking: '#d6cfc2' };
    const mix = <?= json_encode($statusMix) ?>;
    const keys = Object.keys(labels).filter(k => mix[k]);
    const total = keys.reduce((s, k) => s + Number(mix[k]), 0);
    new Chart(document.getElementById('chart-status'), {
        type: 'doughnut',
        data: { labels: keys.map(k => labels[k]), datasets: [{ data: keys.map(k => mix[k]), backgroundColor: keys.map(k => colors[k]), borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }] },
        options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => `${c.raw} alumni · ${Math.round(c.raw / total * 100)}%` } } } },
    });
    ready('chart-status');
    document.getElementById('status-legend').innerHTML = keys.map(k =>
        `<li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm" style="background:${colors[k]}"></span><span class="flex-1 text-[#3a4455]">${labels[k]}</span><span class="font-semibold text-[#102440]">${Math.round(mix[k] / total * 100)}%</span><span class="w-12 text-right text-xs text-[#6b7585]">${mix[k]}</span></li>`).join('');
})();
</script>
<?= $this->endSection() ?>
