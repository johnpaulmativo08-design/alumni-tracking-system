<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/stories') ?>" class="btn-secondary"><?= icon('arrow-left') ?>All stories</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<form method="post" action="<?= site_url($s ? "admin/stories/{$s->id}/edit" : 'admin/stories/new') ?>" enctype="multipart/form-data" class="grid max-w-6xl gap-6 lg:grid-cols-[1fr_20rem]">
    <?= csrf_field() ?>
    <section class="card-pad space-y-4">
        <?= ui_input('title', 'Headline', $s->title ?? null, ['required' => true, 'placeholder' => 'From BSN to the ICU of a Riyadh hospital']) ?>
        <?= ui_input('excerpt', 'Summary (shown on cards)', $s->excerpt ?? null, ['type' => 'textarea', 'rows' => 2, 'required' => true, 'maxlength' => 300]) ?>
        <?= ui_input('body', 'Story', $s->body ?? null, ['type' => 'textarea', 'rows' => 14, 'required' => true], 'Plain paragraphs. Leave a blank line between paragraphs.') ?>
    </section>
    <aside class="space-y-5">
        <section class="card-pad space-y-4">
            <?= ui_select('status', 'Status', ['draft' => 'Draft (hidden)', 'published' => 'Published'], $s->status ?? 'draft', true, null) ?>
            <?= ui_checkbox('is_featured', 'Feature on the home page', (bool) ($s->is_featured ?? false), 'Only one story is featured at a time.') ?>
        </section>
        <section class="card-pad space-y-4">
            <p class="font-semibold text-brand-900">About the alumnus</p>
            <?= ui_input('person_name', 'Name', $s->person_name ?? null) ?>
            <?= ui_input('person_role', 'Role today', $s->person_role ?? null, ['placeholder' => 'ICU Nurse, King Faisal Specialist Hospital']) ?>
            <?= ui_select('program_id', 'Program', $programs, $s->program_id ?? null, false, 'Choose…') ?>
            <?= ui_input('batch_year', 'Batch', $s->batch_year ?? null, ['type' => 'number', 'min' => 1950, 'max' => date('Y')]) ?>
        </section>
        <section class="card-pad space-y-3">
            <p class="font-semibold text-brand-900">Photo</p>
            <div class="photo aspect-[4/3] rounded-lg"><img src="<?= story_img($s->image_path ?? null, (int) ($s->id ?? 0)) ?>" alt=""></div>
            <?= ui_input('image', 'Upload a photo', null, ['type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'], 'JPG, PNG or WebP up to 3 MB. Without a photo, a campus illustration is used.') ?>
        </section>
        <button class="btn-primary w-full py-3"><?= icon('device-floppy') ?>Save story</button>
    </aside>
</form>
<?= $this->endSection() ?>
