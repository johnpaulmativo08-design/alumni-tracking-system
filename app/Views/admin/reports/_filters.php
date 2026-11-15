<?php $f = $r['filters'] ?? []; $qs = service('request')->getGet(); ?>
<form method="get" class="card mb-6 flex flex-wrap items-end gap-3 p-4">
    <?php foreach ($extra ?? [] as $k => $v): ?><input type="hidden" name="<?= esc($k, 'attr') ?>" value="<?= esc((string) $v, 'attr') ?>"><?php endforeach ?>
    <?= $before ?? '' ?>
    <div><label class="label" for="r-from">Batch from</label><input id="r-from" type="number" name="from" min="1950" max="<?= date('Y') ?>" value="<?= esc((string) ($f['from'] ?? ''), 'attr') ?>" placeholder="2018" class="input w-28"></div>
    <div><label class="label" for="r-to">to</label><input id="r-to" type="number" name="to" min="1950" max="<?= date('Y') ?>" value="<?= esc((string) ($f['to'] ?? ''), 'attr') ?>" placeholder="<?= date('Y') ?>" class="input w-28"></div>
    <?php if (count($colleges) > 1): ?>
        <div><label class="label" for="r-college">College</label><select id="r-college" name="college" class="input w-auto"><option value="">All colleges</option><?php foreach ($colleges as $id => $n): ?><option value="<?= $id ?>" <?= (int) ($f['college'] ?? 0) === (int) $id ? 'selected' : '' ?>><?= esc($n) ?></option><?php endforeach ?></select></div>
    <?php endif ?>
    <?= $after ?? '' ?>
    <button class="btn-primary"><?= icon('filter') ?>Apply</button>
    <?php if (auth()->user()->can('reports.export')): ?>
        <div class="ml-auto flex gap-2">
            <a href="<?= site_url("admin/reports/{$report}/export/xlsx") . '?' . http_build_query($qs) ?>" class="btn-secondary"><?= icon('file-spreadsheet', 'text-emerald-700') ?>Excel</a>
            <a href="<?= site_url("admin/reports/{$report}/export/pdf") . '?' . http_build_query($qs + ['view' => 1]) ?>" target="_blank" rel="noopener" class="btn-secondary"><?= icon('eye') ?>Preview PDF</a>
            <a href="<?= site_url("admin/reports/{$report}/export/pdf") . '?' . http_build_query($qs) ?>" class="btn-secondary"><?= icon('file-type-pdf', 'text-red-700') ?>PDF</a>
        </div>
    <?php endif ?>
</form>
