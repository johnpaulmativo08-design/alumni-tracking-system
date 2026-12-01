<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="grid max-w-6xl gap-6 lg:grid-cols-[1fr_22rem]">
    <form method="post" action="<?= site_url('admin/notifications') ?>" class="card-pad space-y-4">
        <?= csrf_field() ?>
        <?= ui_input('title', 'Notification title', null, ['required' => true, 'maxlength' => 200, 'placeholder' => 'Graduate Tracer Study closes in one week']) ?>
        <?= ui_input('body', 'Message (optional)', null, ['type' => 'textarea', 'rows' => 3, 'maxlength' => 500]) ?>
        <?= ui_input('url', 'Link to (optional)', null, ['placeholder' => '/alumni/surveys'], 'A page on this site that opens when the alumnus clicks the notification.') ?>
        <fieldset class="rounded-lg border-[1.5px] border-sand p-4">
            <legend class="px-1 text-sm font-semibold text-brand-900">Audience</legend>
            <div class="grid gap-3 sm:grid-cols-2">
                <?= ui_input('batch', 'Batch (blank = all)', null, ['type' => 'number', 'min' => 1950, 'max' => date('Y'), 'placeholder' => 'All batches']) ?>
                <?= ui_select('program', 'Program', $programs, null, false, 'All programs') ?>
            </div>
            <p class="mt-2 text-xs text-[#6b7585]">Only verified alumni receive notifications.</p>
        </fieldset>
        <button class="btn-primary" data-confirm="Send this notification now?"><?= icon('send') ?>Send notification</button>
    </form>
    <aside class="panel self-start">
        <p class="font-semibold text-brand-900">Recently sent</p>
        <?php if (! $recent): ?><p class="mt-2 text-sm text-[#566173]">Nothing sent yet.</p><?php endif ?>
        <ul class="mt-3 space-y-3 text-sm">
            <?php foreach ($recent as $r): $d = json_decode((string) $r->details, true) ?: []; ?>
                <li><p class="font-medium text-[#1e2735]"><?= esc($d['title'] ?? '') ?></p><p class="text-xs text-[#6b7585]"><?= (int) ($d['recipients'] ?? 0) ?> alumni · batch <?= esc((string) ($d['batch'] ?? 'all')) ?> · <?= esc(time_ago($r->created_at)) ?></p></li>
            <?php endforeach ?>
        </ul>
    </aside>
</div>
<?= $this->endSection() ?>
