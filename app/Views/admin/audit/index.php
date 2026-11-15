<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="mb-4 flex flex-wrap gap-2">
    <a href="<?= site_url('admin/audit') ?>" class="<?= $action === '' ? 'badge-navy' : 'badge-gray' ?> !px-3 !py-1">All</a>
    <?php foreach ($actions as $a): ?><a href="<?= site_url('admin/audit?action=' . urlencode($a)) ?>" class="<?= $action === $a ? 'badge-navy' : 'badge-gray' ?> !px-3 !py-1"><?= esc($a) ?></a><?php endforeach ?>
</div>
<?php if (! $rows): ?>
    <?= empty_state('history', 'Nothing logged yet') ?>
<?php else: ?>
    <div class="table-wrap overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Record</th><th>Details</th><th>IP</th></tr></thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="whitespace-nowrap text-stone-500" title="<?= esc($r->created_at, 'attr') ?>"><?= esc(time_ago($r->created_at)) ?></td>
                        <td><?= esc($r->username ?? $r->email ?? 'System') ?></td>
                        <td><code class="rounded bg-cream-100 px-1.5 py-0.5 text-xs"><?= esc($r->action) ?></code></td>
                        <td class="text-stone-500"><?= $r->entity ? esc($r->entity . ' #' . $r->entity_id) : '—' ?></td>
                        <td class="max-w-sm truncate text-xs text-stone-500" title="<?= esc((string) $r->details, 'attr') ?>"><?= esc((string) $r->details) ?></td>
                        <td class="font-mono text-xs text-stone-400"><?= esc((string) $r->ip_address) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?= view('partials/pager', ['page' => $page, 'pages' => $pages, 'total' => $total]) ?>
<?php endif ?>
<?= $this->endSection() ?>
