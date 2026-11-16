<!doctype html>
<html><head><meta charset="utf-8"><?= view('admin/reports/_pdf_style') ?></head>
<body>
<?php
$f = $r['filters'];
$section = static function (string $title, ?array $d) {
    if (! $d || ! $d['answered']) {
        return '';
    }
    $h = '<h2>' . esc($title) . ' <span style="font-weight:normal;color:#64748b;font-size:8px">(n = ' . $d['answered'] . ')</span></h2><table><tbody>';
    foreach ($d['options'] as $o) {
        $h .= '<tr><td style="width:55%">' . esc($o['label']) . '</td><td style="width:10%">' . $o['n'] . '</td><td style="width:10%">' . $o['pct'] . '%</td><td style="width:25%;text-align:left"><div class="bar" style="width:' . max(1, min(100, $o['pct'])) . '%"></div></td></tr>';
    }

    return $h . '</tbody></table>';
};
?>
<div class="head">
    <div class="uni">Northbridge State University · Office of Alumni Affairs</div>
    <h1>Graduate Employability Report (CHED Graduate Tracer Study)</h1>
    <p><?= esc($r['survey']->title ?? '') ?> · Scope: <?= esc($scope) ?> · Batches <?= esc(($f['from'] ?? 'all') . '–' . ($f['to'] ?? 'present')) ?> · Generated <?= esc($generated) ?></p>
</div>
<table class="kpis"><tr>
    <td><b><?= $r['employed_now']['options'][0]['pct'] ?? '—' ?>%</b>Presently employed</td>
    <td><b><?= number_format($r['total']) ?></b>Respondents</td>
    <td><b><?= $r['targeted'] ? round($r['total'] / $r['targeted'] * 100, 1) : 0 ?>%</b>Response rate</td>
    <td><b><?= $r['job_related']['options'][0]['pct'] ?? '—' ?>%</b>First job related to course</td>
    <td><b><?= $r['satisfaction']['avg'] ?? '—' ?> / 5</b>Satisfaction</td>
</tr></table>
<h2>Employability per program</h2>
<table>
    <thead><tr><th>Program</th><th>Targeted</th><th>Respondents</th><th>Response rate</th><th>Employed</th><th>Not employed</th><th>Never employed</th><th>Employability</th></tr></thead>
    <tbody>
        <?php foreach ($r['rows'] as $x): ?>
            <tr><td><?= esc($x['code']) ?></td><td><?= $x['targeted'] ?></td><td><?= $x['respondents'] ?></td><td><?= $x['response_rate'] ?? '—' ?>%</td><td><?= $x['employed'] ?></td><td><?= $x['not_employed'] ?></td><td><?= $x['never'] ?></td><td><?= $x['employability'] ?? '—' ?>%</td></tr>
        <?php endforeach ?>
    </tbody>
</table>
<?= $section('Present employment status', $r['status']) ?>
<?= $section('Place of work', $r['work_place']) ?>
<?= $section('Time to land the first job', $r['first_job_wait']) ?>
<?= $section('How the first job was found', $r['how_found']) ?>
<?= $section('Initial gross monthly earning', $r['initial_income']) ?>
<?= $section('First job related to the course', $r['job_related']) ?>
<?= $section('Curriculum relevant to the first job', $r['curriculum']) ?>
<?= $section('Competencies useful in the first job', $r['competencies']) ?>
<?= $section('Reasons for not being employed', $r['not_employed']) ?>
<p class="note">Graduate employability = respondents presently employed ÷ respondents who answered the employment question. Multiple-answer items may total more than 100%.</p>
<div class="foot">Northbridge State University — demo project with fictional data</div>
</body></html>
