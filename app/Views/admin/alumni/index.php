<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$tabs  = ['' => 'All', 'pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'];
$badge = ['verified' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-700', 'rejected' => 'bg-red-50 text-red-700'];
$qs    = static fn (array $over) => site_url('admin/alumni') . '?' . http_build_query(array_filter($over + $filters));
$bulk  = $canVerify && $filters['status'] === 'pending' && $rows;
?>
<div class="mb-4 flex flex-wrap gap-1 border-b border-slate-200">
    <?php foreach ($tabs as $key => $label): ?>
        <?php $n = $key === '' ? array_sum($counts) : ($counts[$key] ?? 0); $on = $filters['status'] === $key; ?>
        <a href="<?= esc($qs(['status' => $key, 'page' => null]), 'attr') ?>"
           class="-mb-px border-b-2 px-3 py-2 text-sm <?= $on ? 'border-brand-600 font-medium text-brand-700' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
            <?= esc($label) ?> <span class="ml-1 rounded-full bg-slate-100 px-1.5 text-xs text-slate-600"><?= number_format($n) ?></span>
        </a>
    <?php endforeach ?>
</div>

<form method="get" action="<?= site_url('admin/alumni') ?>" class="mb-4 flex flex-wrap items-end gap-2">
    <input type="hidden" name="status" value="<?= esc($filters['status'], 'attr') ?>">
    <input type="search" name="q" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Name, student no. or email"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm sm:w-64 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none">
    <select name="program" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        <option value="">All programs</option>
        <?php foreach ($programs as $id => $code): ?><option value="<?= $id ?>" <?= $filters['program'] === (int) $id ? 'selected' : '' ?>><?= esc($code) ?></option><?php endforeach ?>
    </select>
    <select name="batch" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        <option value="">All batches</option>
        <?php foreach (range((int) date('Y'), 2018) as $y): ?><option value="<?= $y ?>" <?= $filters['batch'] === $y ? 'selected' : '' ?>><?= $y ?></option><?php endforeach ?>
    </select>
    <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
    <?php if ($filters['q'] || $filters['program'] || $filters['batch']): ?>
        <a href="<?= esc($qs(['q' => null, 'program' => null, 'batch' => null, 'page' => null]), 'attr') ?>" class="px-2 py-2 text-sm text-slate-500 hover:underline">Clear</a>
    <?php endif ?>
</form>

<?php if ($bulk): ?><form method="post" action="<?= site_url('admin/alumni/bulk-approve') ?>" id="bulk-form"><?= csrf_field() ?><?php endif ?>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <?php if ($bulk): ?>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50 px-4 py-2 text-sm">
            <span class="text-slate-500">Bulk-approve only verifies accounts matched to the Registrar's list.</span>
            <button class="rounded-lg bg-emerald-600 px-3 py-1.5 font-medium text-white hover:bg-emerald-700" onclick="return confirm('Verify the selected accounts?')">Approve selected</button>
        </div>
    <?php endif ?>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <?php if ($bulk): ?><th class="w-10 px-4 py-3"><input type="checkbox" aria-label="Select all" onclick="document.querySelectorAll('.row-check').forEach(c => c.checked = this.checked)" class="h-4 w-4 rounded border-slate-300"></th><?php endif ?>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Student no.</th>
                    <th class="px-4 py-3">Program</th>
                    <th class="px-4 py-3">Batch</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><?= $filters['status'] === 'pending' ? 'Signed up' : 'Email' ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($rows as $r): ?>
                    <tr class="hover:bg-slate-50">
                        <?php if ($bulk): ?><td class="px-4 py-3"><input type="checkbox" name="ids[]" value="<?= $r->id ?>" class="row-check h-4 w-4 rounded border-slate-300" <?= $r->graduate_record_id ? '' : 'disabled title="No registrar match"' ?>></td><?php endif ?>
                        <td class="px-4 py-3"><a href="<?= site_url('admin/alumni/' . $r->id) ?>" class="font-medium text-slate-900 hover:text-brand-700 hover:underline"><?= esc("{$r->last_name}, {$r->first_name}") ?></a></td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600"><?= esc($r->student_no) ?></td>
                        <td class="px-4 py-3"><?= esc($r->program) ?></td>
                        <td class="px-4 py-3"><?= esc($r->batch_year) ?></td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-medium <?= $badge[$r->verification_status] ?>"><?= esc(ucfirst($r->verification_status)) ?></span></td>
                        <td class="px-4 py-3 text-slate-500"><?= esc($filters['status'] === 'pending' ? date('M j, Y', strtotime($r->created_at)) : $r->email) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $rows): ?>
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500"><?= $filters['status'] === 'pending' ? 'No accounts waiting for verification. 🎉' : 'No alumni match these filters.' ?></td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($bulk): ?></form><?php endif ?>

<?= view('partials/pager', ['page' => $page, 'pages' => $pages, 'total' => $total]) ?>
<?= $this->endSection() ?>
