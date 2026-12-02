<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$types  = \App\Controllers\Alumni\Documents::TYPES;
$labels = \App\Controllers\Alumni\Documents::STATUS;
$next   = ['pending' => 'processing', 'processing' => 'ready', 'ready' => 'released'];
$open   = (int) (($counts['pending'] ?? 0) + ($counts['processing'] ?? 0) + ($counts['ready'] ?? 0));
?>
<div class="mb-5 flex flex-wrap gap-1 border-b-[1.5px] border-sand">
    <a href="<?= site_url('admin/documents') ?>" class="tab <?= $status === 'open' ? 'tab-active' : '' ?>">All open <span class="badge-gray ml-1 !px-1.5"><?= $open ?></span></a>
    <?php foreach (['pending', 'processing', 'ready', 'released', 'declined'] as $s): ?><a href="<?= site_url('admin/documents?status=' . $s) ?>" class="tab <?= $status === $s ? 'tab-active' : '' ?>"><?= $labels[$s] ?> <span class="badge-gray ml-1 !px-1.5"><?= (int) ($counts[$s] ?? 0) ?></span></a><?php endforeach ?>
</div>
<?php if (! $rows): ?>
    <?= empty_state('file-certificate', 'No requests here', 'New requests from alumni appear in Open.') ?>
<?php else: ?>
    <div class="table-wrap overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Alumnus</th><th>Document</th><th>Details</th><th>Status</th><th>Requested</th><th>Next step</th></tr></thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr class="align-top">
                        <td><a href="<?= site_url('admin/alumni/' . $r->alumni_id) ?>" class="font-medium hover:underline"><?= esc("{$r->last_name}, {$r->first_name}") ?></a><span class="block text-xs text-[#6b7585]"><?= esc($r->student_no) ?> · <?= esc($r->program) ?> <?= esc($r->batch_year) ?></span></td>
                        <td><a href="<?= site_url('admin/documents/' . $r->id) ?>" class="group flex items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-800 text-gold-300"><?= icon(\App\Controllers\Admin\Documents::ICONS[$r->document_type] ?? 'file', 'text-xl') ?></span><span class="font-medium text-brand-900 group-hover:underline"><?= esc($types[$r->document_type][0]) ?></span></a></td>
                        <td class="text-sm"><a href="<?= site_url('admin/documents/' . $r->id) ?>" class="block rounded-lg p-1 -m-1 transition hover:bg-brand-50" title="Open the full request"><?= (int) $r->copies ?>× · <?= esc(\App\Controllers\Alumni\Documents::DELIVERY[$r->delivery]) ?><span class="block text-xs text-[#6b7585]"><?= esc($r->purpose) ?></span><span class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-700">View details <?= icon('arrow-right') ?></span></a></td>
                        <td><span class="badge-navy"><?= esc($labels[$r->status]) ?></span></td>
                        <td class="text-[#566173]"><?= esc(time_ago($r->created_at)) ?></td>
                        <td>
                            <?php if (isset($next[$r->status])): ?>
                                <form method="post" action="<?= site_url("admin/documents/{$r->id}/status") ?>" class="flex flex-wrap items-center gap-1.5">
                                    <?= csrf_field() ?>
                                    <input name="note" maxlength="255" placeholder="Note (optional)" class="input !w-40 !py-1.5 !text-xs">
                                    <button name="status" value="<?= $next[$r->status] ?>" class="btn-primary btn-sm">Mark <?= esc(strtolower($labels[$next[$r->status]])) ?></button>
                                    <?php if ($r->status === 'pending'): ?><button name="status" value="declined" class="btn-ghost btn-sm !text-[#8a2a24]">Decline</button><?php endif ?>
                                </form>
                            <?php else: ?><span class="text-xs text-[#6b7585]"><?= esc($r->staff_note ?? '—') ?></span><?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
