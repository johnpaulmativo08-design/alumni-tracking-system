<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/announcements') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Back</a>
<form method="post" action="<?= site_url($a ? "admin/announcements/{$a->id}/edit" : 'admin/announcements/new') ?>" class="grid max-w-4xl gap-6 lg:grid-cols-3">
    <?= csrf_field() ?>
    <section class="card-pad space-y-4 lg:col-span-2">
        <?= ui_input('title', 'Headline', $a->title ?? null, ['required' => true]) ?>
        <?= ui_input('body', 'Message', $a->body ?? null, ['type' => 'textarea', 'rows' => 10, 'required' => true]) ?>
    </section>
    <aside class="space-y-6">
        <section class="card-pad space-y-4">
            <?= ui_select('audience', 'Who sees it', ['all' => 'Everyone', 'alumni' => 'Alumni only', 'staff' => 'Staff only'], $a->audience ?? 'all', true, null) ?>
            <?= ui_input('published_at', 'Publish at', isset($a->published_at) ? date('Y-m-d\TH:i', strtotime($a->published_at)) : null, ['type' => 'datetime-local'], 'Leave blank to publish now, or pick a future time to schedule.') ?>
            <?= ui_checkbox('is_pinned', 'Pin to the top', (bool) ($a->is_pinned ?? false)) ?>
        </section>
        <div class="flex gap-2">
            <button class="btn-primary flex-1 py-3"><?= icon('send') ?>Publish</button>
            <button name="draft" value="1" class="btn-secondary py-3">Save draft</button>
        </div>
    </aside>
</form>
<?= $this->endSection() ?>
