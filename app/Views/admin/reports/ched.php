<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <a href="<?= site_url('admin/reports') ?>" class="btn-ghost btn-sm"><?= icon('arrow-left') ?>Reports</a>
    <span class="badge-navy"><?= icon('building') ?>Showing: <?= esc($scope) ?></span>
</div>
<?php if (! $r['survey']): ?>
    <?= empty_state('certificate', 'No CHED tracer study yet', 'Create a survey from the CHED template and mark it as the CHED tracer study.', '<a href="' . site_url('admin/surveys/new') . '" class="btn-primary">Create survey</a>') ?>
<?php else: ?>
<?php
$before = '<div><label class="label" for="r-survey">Tracer study</label><select id="r-survey" name="survey" class="input w-auto">';
foreach ($surveys as $s) {
    $before .= '<option value="' . $s->id . '"' . ((int) $s->id === (int) $r['survey']->id ? ' selected' : '') . '>' . esc($s->title) . '</option>';
}
$before .= '</select></div>';
$yes  = $r['employed_now']['options'][0]['pct'] ?? null;
$bars = static function (?array $d, string $color = 'bg-brand-700') {
    if (! $d || ! $d['answered']) {
        return '<p class="text-sm text-stone-400">No answers.</p>';
    }
    $top  = max(array_column($d['options'], 'n'));
    $html = '<ul class="space-y-2">';
    foreach ($d['options'] as $o) {
        $html .= '<li><div class="flex justify-between gap-3 text-sm"><span class="' . ($o['n'] === $top ? 'font-medium text-brand-900' : 'text-stone-600') . '">' . esc($o['label']) . '</span><span class="shrink-0 text-stone-500">' . $o['n'] . ' · ' . $o['pct'] . '%</span></div>'
            . '<div class="mt-1 h-2 rounded-full bg-cream-100"><div class="h-full rounded-full ' . ($o['n'] === $top ? 'bg-brand-500' : $color) . '" style="width:' . min(100, $o['pct']) . '%"></div></div></li>';
    }

    return $html . '</ul><p class="mt-2 text-xs text-stone-400">n = ' . $d['answered'] . '</p>';
};
?>
<?= view('admin/reports/_filters', ['r' => $r, 'colleges' => $colleges, 'report' => 'ched', 'before' => $before]) ?>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="stat !border-brand-800 !bg-brand-800 text-white"><p class="stat-label !text-brand-200"><?= icon('briefcase', 'text-gold-300') ?>Presently employed</p><p class="stat-value !text-white"><?= $yes ?? '—' ?>%</p><p class="mt-1 text-xs text-brand-200">of respondents (graduate employability)</p></div>
    <div class="stat"><p class="stat-label"><?= icon('users', 'text-gold-600') ?>Respondents</p><p class="stat-value"><?= number_format($r['total']) ?></p><p class="mt-1 text-xs text-stone-500">of <?= number_format($r['targeted']) ?> targeted · <?= $r['targeted'] ? round($r['total'] / $r['targeted'] * 100, 1) : 0 ?>%</p></div>
    <div class="stat"><p class="stat-label"><?= icon('target-arrow', 'text-gold-600') ?>First job related to course</p><p class="stat-value"><?= $r['job_related']['options'][0]['pct'] ?? '—' ?>%</p></div>
    <div class="stat"><p class="stat-label"><?= icon('star', 'text-gold-600') ?>Satisfaction</p><p class="stat-value"><?= $r['satisfaction']['avg'] ?? '—' ?><span class="text-base text-stone-400"> / 5</span></p></div>
</div>

<div class="table-wrap mt-6 overflow-x-auto">
    <table class="data-table text-right [&_td:first-child]:text-left [&_th:first-child]:text-left">
        <thead><tr><th>Program</th><th>Targeted</th><th>Respondents</th><th>Response rate</th><th>Employed</th><th>Not employed</th><th>Never employed</th><th>Employability</th></tr></thead>
        <tbody>
            <?php foreach ($r['rows'] as $x): ?>
                <tr>
                    <td class="font-medium text-brand-900"><?= esc($x['code']) ?></td><td><?= $x['targeted'] ?></td><td><?= $x['respondents'] ?></td><td><?= $x['response_rate'] ?? '—' ?>%</td>
                    <td><?= $x['employed'] ?></td><td><?= $x['not_employed'] ?></td><td><?= $x['never'] ?></td>
                    <td><span class="<?= ($x['employability'] ?? 0) >= 80 ? 'badge-green' : (($x['employability'] ?? 0) >= 65 ? 'badge-gold' : 'badge-red') ?>"><?= $x['employability'] ?? '—' ?>%</span></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="card-pad"><h3 class="section-title mb-4">Time to land the first job</h3><?= $bars($r['first_job_wait']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">How the first job was found</h3><?= $bars($r['how_found']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">Present employment status</h3><?= $bars($r['status']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">Initial gross monthly earning</h3><?= $bars($r['initial_income']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">Place of work</h3><?= $bars($r['work_place']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">Reasons for not being employed</h3><?= $bars($r['not_employed']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">Curriculum relevant to first job</h3><?= $bars($r['curriculum']) ?></section>
    <section class="card-pad"><h3 class="section-title mb-4">Competencies useful in the first job</h3><?= $bars($r['competencies']) ?></section>
</div>
<p class="mt-3 text-xs text-stone-500">Graduate employability = respondents presently employed ÷ respondents who answered the employment question. Multiple-answer items can exceed 100% in total.</p>
<?php endif ?>
<?= $this->endSection() ?>
