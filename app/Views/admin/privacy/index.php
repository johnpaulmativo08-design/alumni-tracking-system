<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<p class="muted mb-5">Respond within 15 working days (RA 10173). Corrections: update the record, then mark complete. Deletions: completing removes personal data and disables the account.</p>
<?php if (! $rows): ?>
    <?= empty_state('shield-check', 'No privacy requests', 'Requests from alumni to correct or delete their data will appear here.') ?>
<?php else: ?>
    <div class="space-y-3">
        <?php foreach ($rows as $r): ?>
            <div class="card flex flex-wrap items-start gap-4 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl <?= $r->type === 'deletion' ? 'bg-red-50 text-red-700' : 'bg-brand-50 text-brand-700' ?>"><?= icon($r->type === 'deletion' ? 'trash' : 'edit', 'text-lg') ?></span>
                <div class="min-w-0 flex-1">
                    <p class="font-medium text-brand-900"><?= $r->type === 'deletion' ? 'Delete account' : 'Correct records' ?> · <?php if ($r->alumni_id): ?><a href="<?= site_url('admin/alumni/' . $r->alumni_id) ?>" class="hover:underline"><?= esc("{$r->first_name} {$r->last_name}") ?></a><?php endif ?></p>
                    <p class="text-xs text-stone-500"><?= esc($r->email) ?> · <?= esc($r->student_no) ?> · <?= esc(date('M j, Y', strtotime($r->created_at))) ?> (<?= esc(time_ago($r->created_at)) ?>)</p>
                    <?php if ($r->details): ?><p class="mt-2 rounded-xl bg-cream p-3 text-sm text-stone-700"><?= esc($r->details) ?></p><?php endif ?>
                    <?php if ($r->note): ?><p class="mt-2 text-xs text-stone-500">Note: <?= esc($r->note) ?></p><?php endif ?>
                </div>
                <?php if ($r->status === 'pending'): ?>
                    <form method="post" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                        <?= csrf_field() ?>
                        <input name="note" maxlength="255" placeholder="Note to the alumnus (optional)" class="input w-full sm:w-64 !py-1.5">
                        <button formaction="<?= site_url("admin/privacy-requests/{$r->id}/complete") ?>" class="<?= $r->type === 'deletion' ? 'btn-danger' : 'btn-success' ?> btn-sm" <?= $r->type === 'deletion' ? 'data-confirm="Delete this person\'s personal data and disable their account? This cannot be undone."' : '' ?>><?= icon('check') ?>Complete</button>
                        <button formaction="<?= site_url("admin/privacy-requests/{$r->id}/decline") ?>" class="btn-secondary btn-sm">Decline</button>
                    </form>
                <?php else: ?>
                    <?= status_badge($r->status === 'completed' ? 'approved' : 'rejected', ucfirst($r->status)) ?>
                <?php endif ?>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
