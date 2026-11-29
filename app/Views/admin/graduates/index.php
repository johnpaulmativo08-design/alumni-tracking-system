<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$badge = ['verified' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-700', 'rejected' => 'bg-red-50 text-red-700'];
$select = $canInvite;
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-stone-500">The Registrar's official list. New sign-ups are matched against it by student number and birthdate.</p>
    <a href="<?= site_url('admin/graduates/import') ?>" class="btn-primary">Import from Excel</a>
</div>

<form method="get" action="<?= site_url('admin/graduates') ?>" class="mb-4 flex flex-wrap items-end gap-2">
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
    <select name="account" class="input w-auto">
        <option value="">Any account status</option>
        <option value="none" <?= $filters['account'] === 'none' ? 'selected' : '' ?>>No account yet</option>
        <option value="has" <?= $filters['account'] === 'has' ? 'selected' : '' ?>>Has account</option>
    </select>
    <button class="btn-primary">Filter</button>
</form>

<?php if ($select): ?>
<form method="post" action="<?= site_url('admin/graduates/invite') ?>">
    <?= csrf_field() ?>
    <?php foreach (['program', 'batch', 'q'] as $k): ?><input type="hidden" name="<?= $k ?>" value="<?= esc((string) $filters[$k], 'attr') ?>"><?php endforeach ?>
<?php endif ?>
<div class="table-wrap">
    <?php if ($select): ?>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b-[1.5px] border-sand bg-cream px-4 py-2 text-sm">
            <span class="text-stone-500">Invite = create a verified account and email a link to set a password. <?= number_format($invitable) ?> graduate(s) in this filter can be invited.</span>
            <div class="flex gap-2">
                <button name="scope" value="selected" class="btn-secondary btn-sm" onclick="return confirm('Create accounts and send invites to the selected graduates?')">Invite selected</button>
                <?php if ($invitable > 0): ?>
                    <button name="scope" value="filtered" class="btn-primary" onclick="return confirm('Create accounts and send invites to <?= min(500, $invitable) ?> graduate(s) in this filter?')">Invite all in filter<?= $invitable > 500 ? ' (first 500)' : '' ?></button>
                <?php endif ?>
            </div>
        </div>
    <?php endif ?>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <?php if ($select): ?><th class="w-10 px-4 py-3"><input type="checkbox" aria-label="Select all" onclick="document.querySelectorAll('.row-check:not(:disabled)').forEach(c => c.checked = this.checked)" class="h-4 w-4 rounded border-sand accent-brand-800"></th><?php endif ?>
                    <th class="px-4 py-3">Student no.</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Program</th>
                    <th class="px-4 py-3">Graduated</th>
                    <th class="px-4 py-3">Email on file</th>
                    <th class="px-4 py-3">Account</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <?php if ($select): ?><td class="px-4 py-3"><input type="checkbox" name="ids[]" value="<?= $r->id ?>" class="row-check h-4 w-4 rounded border-sand accent-brand-800" <?= ! $r->alumni_id && $r->email ? '' : 'disabled' ?>></td><?php endif ?>
                        <td class="px-4 py-3 font-mono text-xs text-stone-600"><?= esc($r->student_no) ?></td>
                        <td class="px-4 py-3"><?= esc("{$r->last_name}, {$r->first_name}") ?><?= $r->honors ? ' <span class="ml-1 text-xs text-amber-700">' . esc($r->honors) . '</span>' : '' ?></td>
                        <td class="px-4 py-3"><?= esc($r->program) ?></td>
                        <td class="px-4 py-3"><?= esc($r->year_graduated) ?></td>
                        <td class="px-4 py-3 text-stone-500"><?= esc($r->email ?? '—') ?></td>
                        <td class="px-4 py-3">
                            <?php if ($r->alumni_id): ?>
                                <a href="<?= site_url('admin/alumni/' . $r->alumni_id) ?>" class="hover:opacity-80"><?= status_badge($r->verification_status) ?></a>
                            <?php else: ?>
                                <span class="text-xs text-stone-400">None</span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $rows): ?><tr><td colspan="7" class="px-4 py-10 text-center text-stone-500">No graduates match these filters.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($select): ?></form><?php endif ?>

<?= view('partials/pager', ['page' => $page, 'pages' => $pages, 'total' => $total]) ?>
<?= $this->endSection() ?>
