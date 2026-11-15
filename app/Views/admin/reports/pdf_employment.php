<!doctype html>
<html><head><meta charset="utf-8"><?= view('admin/reports/_pdf_style') ?></head>
<body>
<?php $t = $r['total']; $f = $r['filters']; $pct = static fn ($v) => $v === null ? '—' : $v . '%'; ?>
<div class="head">
    <div class="uni">Northbridge State University · Office of Alumni Affairs</div>
    <h1>Employment Rate Report — by <?= $r['group'] === 'batch' ? 'Batch' : 'Program' ?></h1>
    <p>Scope: <?= esc($scope) ?> · Batches <?= esc(($f['from'] ?? 'all') . '–' . ($f['to'] ?? 'present')) ?> · Generated <?= esc($generated) ?></p>
</div>
<table class="kpis"><tr>
    <td><b><?= $pct($t['rate']) ?></b>Employment rate</td>
    <td><b><?= $pct($t['related_pct']) ?></b>Course-related jobs</td>
    <td><b><?= $pct($t['abroad_pct']) ?></b>Working abroad</td>
    <td><b><?= $t['months'] ?? '—' ?></b>Avg months to first job</td>
    <td><b><?= number_format($t['traced']) ?></b>Alumni traced</td>
</tr></table>
<table>
    <thead><tr><th><?= $r['group'] === 'batch' ? 'Batch' : 'Program' ?></th><th>Graduates</th><th>Traced</th><th>Traced %</th><th>Employed</th><th>Self-emp.</th><th>Unemployed</th><th>Studying</th><th>Not seeking</th><th>Employment rate</th><th>Related</th><th>Abroad</th><th>Mo. to job</th></tr></thead>
    <tbody>
        <?php foreach ($r['rows'] as $x): ?>
            <tr><td><?= esc($x['label']) ?></td><td><?= $x['graduates'] ?></td><td><?= $x['traced'] ?></td><td><?= $pct($x['traced_pct']) ?></td><td><?= $x['employed'] ?></td><td><?= $x['self_employed'] ?></td><td><?= $x['unemployed'] ?></td><td><?= $x['studying'] ?></td><td><?= $x['not_seeking'] ?></td><td><?= $pct($x['rate']) ?></td><td><?= $pct($x['related_pct']) ?></td><td><?= $pct($x['abroad_pct']) ?></td><td><?= $x['months'] ?? '—' ?></td></tr>
        <?php endforeach ?>
        <tr class="total"><td>All</td><td><?= $t['graduates'] ?></td><td><?= $t['traced'] ?></td><td><?= $pct($t['traced_pct']) ?></td><td><?= $t['employed'] ?></td><td><?= $t['self_employed'] ?></td><td><?= $t['unemployed'] ?></td><td><?= $t['studying'] ?></td><td><?= $t['not_seeking'] ?></td><td><?= $pct($t['rate']) ?></td><td><?= $pct($t['related_pct']) ?></td><td><?= $pct($t['abroad_pct']) ?></td><td><?= $t['months'] ?? '—' ?></td></tr>
    </tbody>
</table>
<p class="note">Employment rate = (employed + self-employed) ÷ (employed + self-employed + unemployed). Alumni in further studies or not seeking work are outside the labor force. Traced = verified alumni accounts; graduates = Registrar's official list. Source: alumni career records (current status).</p>
<div class="foot">Northbridge State University — demo project with fictional data</div>
</body></html>
