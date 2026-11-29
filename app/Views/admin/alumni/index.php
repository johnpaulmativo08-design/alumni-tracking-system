<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$tabs  = ['' => 'All', 'pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'];
$badge = ['verified' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-700', 'rejected' => 'bg-red-50 text-red-700'];
$qs    = static fn (array $over) => site_url('admin/alumni') . '?' . http_build_query(array_filter($over + $filters));
$bulk  = $canVerify && $filters['status'] === 'pending' && $rows;
?>
<div class="mb-5 flex flex-wrap gap-1 border-b-[1.5px] border-sand">
    <?php foreach ($tabs as $key => $label): ?>
        <?php $n = $key === '' ? array_sum($counts) : ($counts[$key] ?? 0); $on = $filters['status'] === $key; ?>
        <a href="<?= esc($qs(['status' => $key, 'page' => null]), 'attr') ?>"
           class="tab <?= $on ? 'tab-active' : '' ?>">
            <?= esc($label) ?> <span class="ml-1 rounded-full bg-stone-100 px-1.5 text-xs text-stone-600"><?= number_format($n) ?></span>
        </a>
    <?php endforeach ?>
</div>

<form method="get" action="<?= site_url('admin/alumni') ?>" class="mb-4 flex flex-wrap items-end gap-2">
    <input type="hidden" name="status" value="<?= esc($filters['status'], 'attr') ?>">
    <input type="search" name="q" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Name, student no. or email"
           class="input sm:w-64">
    <select name="program" class="input w-auto">
        <option value="">All programs</option>
        <?php foreach ($programs as $id => $code): ?><option value="<?= $id ?>" <?= $filters['program'] === (int) $id ? 'selected' : '' ?>><?= esc($code) ?></option><?php endforeach ?>
    </select>
    <select name="batch" class="input w-auto">
        <option value="">All batches</option>
        <?php foreach (range((int) date('Y'), 2018) as $y): ?><option value="<?= $y ?>" <?= $filters['batch'] === $y ? 'selected' : '' ?>><?= $y ?></option><?php endforeach ?>
    </select>
    <select name="sort" class="input w-auto" aria-label="Sort by" onchange="this.form.submit()">
        <?php
        $current  = $filters['sort'] ?: (['pending' => 'oldest', 'verified' => 'reviewed'][$filters['status']] ?? 'name');
        $sortOpts = ($filters['status'] === 'pending' ? [] : ['reviewed' => ['verified' => 'Recently approved', 'rejected' => 'Recently rejected'][$filters['status']] ?? 'Recently approved or rejected'])
            + ['recent' => 'Recently signed up', 'name' => 'Name (A–Z)', 'oldest' => 'Oldest sign-ups first'];
        ?>
        <?php foreach ($sortOpts as $k => $l): ?>
            <option value="<?= $k ?>" <?= $current === $k ? 'selected' : '' ?>><?= $l ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn-primary">Filter</button>
    <?php if ($filters['q'] || $filters['program'] || $filters['batch']): ?>
        <a href="<?= esc($qs(['q' => null, 'program' => null, 'batch' => null, 'page' => null]), 'attr') ?>" class="px-2 py-2 text-sm text-stone-500 hover:underline">Clear</a>
    <?php endif ?>
    <?php if (auth()->user()->can('reports.export')): ?>
        <a href="<?= esc(site_url('admin/alumni/export') . '?' . http_build_query(array_filter($filters)), 'attr') ?>" class="btn-secondary ml-auto"><?= icon('file-spreadsheet', 'text-emerald-700') ?>Export <?= number_format($total) ?> to Excel</a>
    <?php endif ?>
</form>

<?php if ($bulk): ?><form method="post" action="<?= site_url('admin/alumni/bulk-approve') ?>" id="bulk-form"><?= csrf_field() ?><?php endif ?>
<div class="table-wrap">
    <?php if ($bulk): ?>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b-[1.5px] border-sand bg-cream px-4 py-2 text-sm">
            <span class="text-stone-500">Bulk-approve only verifies accounts matched to the Registrar's list.</span>
            <button class="btn-success" data-confirm="Verify the selected accounts?">Approve selected</button>
        </div>
    <?php endif ?>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <?php if ($bulk): ?><th class="w-10 px-4 py-3"><input type="checkbox" aria-label="Select all" onclick="document.querySelectorAll('.row-check').forEach(c => c.checked = this.checked)" class="h-4 w-4 rounded border-sand accent-brand-800"></th><?php endif ?>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Student no.</th>
                    <th class="px-4 py-3">Program</th>
                    <th class="px-4 py-3">Batch</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><?= $filters['status'] === 'pending' ? 'Signed up' : 'Email' ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <?php if ($bulk): ?><td class="px-4 py-3"><input type="checkbox" name="ids[]" value="<?= $r->id ?>" class="row-check h-4 w-4 rounded border-sand accent-brand-800" <?= $r->graduate_record_id ? '' : 'disabled title="No registrar match"' ?>></td><?php endif ?>
                        <td class="px-4 py-3"><a href="<?= site_url('admin/alumni/' . $r->id) ?>" class="font-medium text-stone-900 hover:text-brand-700 hover:underline"><?= esc("{$r->last_name}, {$r->first_name}") ?></a></td>
                        <td class="px-4 py-3 font-mono text-xs text-stone-600"><?= esc($r->student_no) ?></td>
                        <td class="px-4 py-3"><?= esc($r->program) ?></td>
                        <td class="px-4 py-3"><?= esc($r->batch_year) ?></td>
                        <td class="px-4 py-3"><?= status_badge($r->verification_status) ?><?php if ($r->verification_status !== 'pending' && $r->verified_at): ?><span class="mt-1 block text-xs text-[#6b7585]" title="<?= esc(date('M j, Y g:i A', strtotime($r->verified_at)), 'attr') ?>"><?= $r->verification_status === 'verified' ? 'Approved' : 'Rejected' ?> <?= esc(time_ago($r->verified_at)) ?></span><?php endif ?></td>
                        <td class="px-4 py-3 text-stone-500"><?= esc($filters['status'] === 'pending' ? date('M j, Y', strtotime($r->created_at)) : $r->email) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $rows): ?>
                    <tr><td colspan="7" class="px-4 py-10 text-center text-stone-500"><?= $filters['status'] === 'pending' ? 'No accounts waiting for verification. 🎉' : 'No alumni match these filters.' ?></td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($bulk): ?></form><?php endif ?>

<?= view('partials/pager', ['page' => $page, 'pages' => $pages, 'total' => $total]) ?>
<?= $this->endSection() ?>
