<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="<?= site_url($e ? 'admin/events/' . $e->id : 'admin/events') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Back</a>
<form method="post" action="<?= site_url($e ? "admin/events/{$e->id}/edit" : 'admin/events/new') ?>" class="grid max-w-4xl gap-6 lg:grid-cols-3">
    <?= csrf_field() ?>
    <section class="card-pad space-y-4 lg:col-span-2">
        <?= ui_input('title', 'Event title', $e->title ?? null, ['required' => true, 'placeholder' => 'Grand Alumni Homecoming 2026']) ?>
        <?= ui_input('description', 'Description', $e->description ?? null, ['type' => 'textarea', 'rows' => 6, 'placeholder' => 'Program, dress code, what to bring…']) ?>
        <?= ui_input('venue', 'Venue', $e->venue ?? null, ['required' => true, 'placeholder' => 'University Gymnasium, Main Campus']) ?>
    </section>
    <aside class="space-y-6">
        <section class="card-pad space-y-4">
            <?= ui_input('starts_at', 'Starts', isset($e->starts_at) ? date('Y-m-d\TH:i', strtotime($e->starts_at)) : null, ['type' => 'datetime-local', 'required' => true]) ?>
            <?= ui_input('ends_at', 'Ends', isset($e->ends_at) ? date('Y-m-d\TH:i', strtotime($e->ends_at)) : null, ['type' => 'datetime-local']) ?>
            <?= ui_input('capacity', 'Capacity', $e->capacity ?? null, ['type' => 'number', 'min' => 1, 'placeholder' => 'No limit'], 'RSVPs stop when full.') ?>
            <?= ui_select('status', 'Status', ['draft' => 'Draft (hidden)', 'published' => 'Published', 'cancelled' => 'Cancelled'], $e->status ?? 'published', true, null) ?>
        </section>
        <button class="btn-primary w-full py-3"><?= icon('device-floppy') ?>Save event</button>
    </aside>
</form>
<?= $this->endSection() ?>
