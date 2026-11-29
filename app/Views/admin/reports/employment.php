<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$t     = $r['total'];
$group = $r['group'];
$after = '<div><span class="label">Group by</span><div class="flex rounded-xl border-[1.5px] border-sand bg-white p-0.5 text-sm">'
    . '<label class="cursor-pointer"><input type="radio" name="group" value="program" class="peer sr-only" ' . ($group === 'program' ? 'checked' : '') . '><span class="block rounded-lg px-3 py-1.5 peer-checked:bg-brand-800 peer-checked:text-white">Program</span></label>'
    . '<label class="cursor-pointer"><input type="radio" name="group" value="batch" class="peer sr-only" ' . ($group === 'batch' ? 'checked' : '') . '><span class="block rounded-lg px-3 py-1.5 peer-checked:bg-brand-800 peer-checked:text-white">Batch</span></label></div></div>';
$pct = static fn ($v) => $v === null ? '—' : $v . '%';
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <a href="<?= site_url('admin/reports') ?>" class="btn-ghost btn-sm"><?= icon('arrow-left') ?>Reports</a>
    <span class="badge-navy"><?= icon('building') ?>Showing: <?= esc($scope) ?></span>
</div>
<?= view('admin/reports/_filters', ['r' => $r, 'colleges' => $colleges, 'report' => 'employment', 'after' => $after]) ?>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="stat !border-brand-800 !bg-brand-800 text-white"><p class="stat-label !text-brand-200"><?= icon('briefcase', 'text-gold-300') ?>Employment rate</p><p class="stat-value !text-white"><?= $pct($t['rate']) ?></p><p class="mt-1 text-xs text-brand-200"><?= number_format($t['working']) ?> working of <?= number_format($t['working'] + $t['unemployed']) ?> in the labor force</p></div>
    <div class="stat"><p class="stat-label"><?= icon('target-arrow', 'text-gold-600') ?>Course-related jobs</p><p class="stat-value"><?= $pct($t['related_pct']) ?></p><p class="mt-1 text-xs text-stone-500">of working alumni</p></div>
    <div class="stat"><p class="stat-label"><?= icon('world', 'text-gold-600') ?>Working abroad</p><p class="stat-value"><?= $pct($t['abroad_pct']) ?></p><p class="mt-1 text-xs text-stone-500">of working alumni</p></div>
    <div class="stat"><p class="stat-label"><?= icon('hourglass', 'text-gold-600') ?>Months to first job</p><p class="stat-value"><?= $t['months'] ?? '—' ?></p><p class="mt-1 text-xs text-stone-500">average</p></div>
</div>

<section class="card-pad mt-6">
    <h3 class="section-title mb-4">Employment rate by <?= $group ?></h3>
    <div class="relative h-72"><canvas id="emp-chart" role="img" aria-label="Employment rate chart"></canvas></div>
</section>

<div class="table-wrap mt-6 overflow-x-auto">
    <table class="data-table text-right [&_td:first-child]:text-left [&_th:first-child]:text-left">
        <thead><tr><th><?= $group === 'batch' ? 'Batch' : 'Program' ?></th><th>Graduates</th><th>Traced</th><th>Employed</th><th>Self-emp.</th><th>Unemployed</th><th>Studying</th><th>Not seeking</th><th>Rate</th><th>Related</th><th>Abroad</th><th>Mo. to job</th></tr></thead>
        <tbody>
            <?php foreach ($r['rows'] as $x): ?>
                <tr>
                    <td><span class="font-medium text-brand-900"><?= esc($x['label']) ?></span><?php if (! empty($x['name'])): ?><span class="block max-w-xs truncate text-xs text-stone-500"><?= esc($x['name']) ?></span><?php endif ?></td>
                    <td><?= number_format($x['graduates']) ?></td>
                    <td><?= number_format($x['traced']) ?> <span class="text-xs text-stone-400"><?= $pct($x['traced_pct']) ?></span></td>
                    <td><?= $x['employed'] ?></td><td><?= $x['self_employed'] ?></td><td><?= $x['unemployed'] ?></td><td><?= $x['studying'] ?></td><td><?= $x['not_seeking'] ?></td>
                    <td><span class="<?= ($x['rate'] ?? 0) >= 80 ? 'badge-green' : (($x['rate'] ?? 0) >= 65 ? 'badge-gold' : 'badge-red') ?>"><?= $pct($x['rate']) ?></span></td>
                    <td><?= $pct($x['related_pct']) ?></td><td><?= $pct($x['abroad_pct']) ?></td><td><?= $x['months'] ?? '—' ?></td>
                </tr>
            <?php endforeach ?>
            <tr class="bg-cream font-semibold">
                <td>All</td><td><?= number_format($t['graduates']) ?></td><td><?= number_format($t['traced']) ?> <span class="text-xs text-stone-400"><?= $pct($t['traced_pct']) ?></span></td>
                <td><?= $t['employed'] ?></td><td><?= $t['self_employed'] ?></td><td><?= $t['unemployed'] ?></td><td><?= $t['studying'] ?></td><td><?= $t['not_seeking'] ?></td>
                <td><?= $pct($t['rate']) ?></td><td><?= $pct($t['related_pct']) ?></td><td><?= $pct($t['abroad_pct']) ?></td><td><?= $t['months'] ?? '—' ?></td>
            </tr>
        </tbody>
    </table>
</div>
<p class="mt-3 text-xs text-stone-500">Employment rate = (employed + self-employed) ÷ (employed + self-employed + unemployed). Alumni in further studies or not seeking work are outside the labor force. “Traced” = verified alumni accounts; graduates = Registrar's list.</p>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(() => {
    const rows = <?= json_encode(array_map(static fn ($x) => ['l' => (string) $x['label'], 'rate' => $x['rate'], 'rel' => $x['related_pct']], $r['rows'])) ?>;
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif'; Chart.defaults.color = '#64748b';
    new Chart(document.getElementById('emp-chart'), {
        type: 'bar',
        data: { labels: rows.map(r => r.l), datasets: [
            { label: 'Employment rate', data: rows.map(r => r.rate), backgroundColor: '#102440', borderRadius: 6, maxBarThickness: 28 },
            { label: 'Course-related', data: rows.map(r => r.rel), backgroundColor: '#b8903c', borderRadius: 6, maxBarThickness: 28 },
        ] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => `${c.dataset.label}: ${c.raw ?? '—'}%` } } },
            scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' }, grid: { color: '#eceef4' } }, x: { grid: { display: false } } } },
    });
})();
</script>
<?= $this->endSection() ?>
