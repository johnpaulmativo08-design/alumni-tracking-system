<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/graduates') ?>" class="text-sm text-brand-700 hover:underline">← Back to graduate list</a>

<?php if (! $preview): ?>
    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <form method="post" action="<?= site_url('admin/graduates/import') ?>" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 lg:col-span-2">
            <?= csrf_field() ?>
            <h2 class="text-lg font-semibold">Upload the graduate list</h2>
            <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-300 px-6 py-10 text-center hover:border-brand-500 hover:bg-brand-50">
                <span class="text-sm font-medium text-slate-700">Choose an Excel or CSV file</span>
                <span class="text-xs text-slate-500">.xlsx, .xls or .csv · up to 5 MB · up to 5,000 rows</span>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="mt-2 text-sm">
            </label>
            <p class="text-sm text-slate-500">Nothing is saved yet — you'll see a preview of new, changed and invalid rows first.</p>
            <button class="rounded-lg bg-brand-600 px-5 py-2.5 font-medium text-white hover:bg-brand-700">Preview import</button>
        </form>
        <aside class="space-y-3 rounded-xl border border-slate-200 bg-white p-6 text-sm">
            <h3 class="font-semibold">File format</h3>
            <p class="text-slate-600">First row = column headers:</p>
            <p class="font-mono text-xs leading-6 text-slate-700">student_no, last_name, first_name, middle_name, sex, birthdate, program_code, year_graduated, semester, honors, email</p>
            <ul class="list-disc space-y-1 pl-5 text-slate-600">
                <li><b>student_no</b> like 2018-00123 (existing numbers are updated)</li>
                <li><b>sex</b>: male/female (or M/F)</li>
                <li><b>birthdate</b>: YYYY-MM-DD or an Excel date</li>
                <li><b>program_code</b>: e.g. BSIT, BSN</li>
                <li><b>semester</b>: 1st, 2nd or summer (default 2nd)</li>
            </ul>
            <a href="<?= site_url('admin/graduates/template') ?>" class="inline-block rounded-lg border border-slate-300 px-3 py-2 font-medium hover:bg-slate-50">Download template (.csv)</a>
        </aside>
    </div>
<?php else: ?>
    <?php
    $c     = $preview['counts'];
    $style = ['new' => 'bg-emerald-50 text-emerald-700', 'update' => 'bg-sky-50 text-sky-700', 'same' => 'bg-slate-100 text-slate-500', 'error' => 'bg-red-50 text-red-700'];
    $label = ['new' => 'New', 'update' => 'Update', 'same' => 'No change', 'error' => 'Error'];
    $show  = array_values(array_filter($preview['rows'], static fn ($r) => $r['status'] !== 'same'));
    ?>
    <h2 class="mt-4 text-lg font-semibold">Preview: <?= esc($fileName) ?></h2>
    <div class="mt-3 grid gap-3 sm:grid-cols-4">
        <?php foreach ($label as $k => $l): ?>
            <div class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-sm text-slate-500"><?= $l ?></p><p class="text-2xl font-bold"><?= number_format($c[$k]) ?></p></div>
        <?php endforeach ?>
    </div>

    <form method="post" action="<?= site_url('admin/graduates/import/confirm') ?>" class="mt-4 flex flex-wrap items-center gap-3">
        <?= csrf_field() ?><input type="hidden" name="token" value="<?= esc($token, 'attr') ?>">
        <button <?= $c['new'] + $c['update'] === 0 ? 'disabled' : '' ?> class="rounded-lg bg-brand-600 px-5 py-2.5 font-medium text-white hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50">
            Import <?= number_format($c['new']) ?> new and <?= number_format($c['update']) ?> updated
        </button>
        <a href="<?= site_url('admin/graduates/import') ?>" class="text-sm text-slate-500 hover:underline">Cancel</a>
        <?php if ($c['error']): ?><span class="text-sm text-red-700">Rows with errors will be skipped — fix them in the file and import again.</span><?php endif ?>
    </form>

    <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Row</th><th class="px-4 py-3">Result</th><th class="px-4 py-3">Student no.</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Details</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach (array_slice($show, 0, 300) as $r): ?>
                    <tr>
                        <td class="px-4 py-2 text-slate-500"><?= $r['line'] ?></td>
                        <td class="px-4 py-2"><span class="rounded-full px-2 py-0.5 text-xs font-medium <?= $style[$r['status']] ?>"><?= $label[$r['status']] ?></span></td>
                        <td class="px-4 py-2 font-mono text-xs"><?= esc((string) ($r['raw']['student_no'] ?? '')) ?></td>
                        <td class="px-4 py-2"><?= esc(trim(($r['raw']['last_name'] ?? '') . ', ' . ($r['raw']['first_name'] ?? ''), ', ')) ?></td>
                        <td class="px-4 py-2 text-xs <?= $r['errors'] ? 'text-red-700' : 'text-slate-500' ?>">
                            <?= esc($r['errors'] ? implode('; ', $r['errors']) : ($r['changes'] ? 'Changes: ' . implode(', ', $r['changes']) : '')) ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $show): ?><tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Every row already matches the list — nothing to import.</td></tr><?php endif ?>
            </tbody>
        </table>
        <?php if (count($show) > 300): ?><p class="border-t border-slate-100 px-4 py-2 text-xs text-slate-500">Showing the first 300 of <?= count($show) ?> rows.</p><?php endif ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
