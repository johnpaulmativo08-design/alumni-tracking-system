<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php $opts = config('Alumni'); ?>
<div class="mb-6">
    <h2 class="page-title">My profile</h2>
    <p class="text-sm text-stone-500">Keep your contact details current so the Alumni Office can reach you.</p>
</div>

<form action="<?= site_url('alumni/profile') ?>" method="post" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
    <?= csrf_field() ?>

    <section class="card-pad lg:col-span-1">
        <div class="flex items-center gap-4">
            <?php if ($profile->photo_path): ?>
                <img src="<?= site_url('media/photo/' . $profile->id) ?>" alt="" class="h-20 w-20 rounded-full object-cover">
            <?php else: ?>
                <div class="grid h-20 w-20 place-items-center rounded-full bg-gold-100 text-2xl font-semibold text-gold-800"><?= esc(mb_substr($profile->first_name, 0, 1) . mb_substr($profile->last_name, 0, 1)) ?></div>
            <?php endif ?>
            <div>
                <p class="font-semibold"><?= esc("{$profile->first_name} {$profile->middle_name} {$profile->last_name}") ?></p>
                <p class="text-sm text-stone-500"><?= esc($profile->student_no) ?></p>
            </div>
        </div>
        <dl class="mt-5 space-y-3 text-sm">
            <div><dt class="text-stone-500">Program</dt><dd class="font-medium"><?= esc($profile->program_name) ?></dd></div>
            <div><dt class="text-stone-500">Batch</dt><dd class="font-medium"><?= esc($profile->batch_year) ?></dd></div>
            <div><dt class="text-stone-500">Birthdate</dt><dd class="font-medium"><?= esc(date('F j, Y', strtotime($profile->birthdate))) ?></dd></div>
            <div><dt class="text-stone-500">Account</dt><dd class="font-medium"><?= esc(ucfirst($profile->verification_status)) ?></dd></div>
        </dl>
        <p class="mt-4 text-xs text-stone-500">These come from the Registrar's records. To correct them, contact the Registrar's Office.</p>
        <div class="mt-5">
            <?= ui_input('photo', 'Change photo', null, ['type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'], 'JPG, PNG or WebP, up to 2 MB.') ?>
        </div>
    </section>

    <section class="space-y-4 card-pad lg:col-span-2">
        <h3 class="font-semibold">Contact and address</h3>
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_select('civil_status', 'Civil status', $opts->civilStatus, $profile->civil_status, true, null) ?>
            <?= ui_input('contact_no', 'Mobile number', $profile->contact_no, ['inputmode' => 'tel', 'placeholder' => '0917 123 4567']) ?>
        </div>
        <?= ui_input('address', 'Street address', $profile->address, ['placeholder' => 'House no., street, barangay']) ?>
        <div class="grid gap-4 sm:grid-cols-3">
            <?= ui_input('city', 'City / municipality', $profile->city) ?>
            <?= ui_input('province', 'Province', $profile->province) ?>
            <?= ui_input('country', 'Country', $profile->country, ['required' => true]) ?>
        </div>

        <?= ui_input('headline', 'Professional headline', $profile->headline, ['maxlength' => 160, 'placeholder' => 'e.g. Staff Nurse at The Medical City Clark'], 'A short line shown with your name in the directory.') ?>

        <h3 class="section-title pt-2">Privacy</h3>
        <?= ui_checkbox('privacy_show_in_directory', 'List me in the members-only alumni directory', (bool) $profile->privacy_show_in_directory, 'Other verified alumni can find your name, program, batch and photo.') ?>
        <?= ui_checkbox('privacy_show_contact', 'Show my email and mobile number to members', (bool) $profile->privacy_show_contact) ?>
        <?= ui_checkbox('privacy_public', 'Also show me in the PUBLIC directory on the alumni website', (bool) $profile->privacy_public, 'Anyone can then see your name, program, batch and headline — never your contact details. Off unless you turn it on.') ?>

        <div class="flex justify-end pt-2">
            <button type="submit" class="btn-primary">Save profile</button>
        </div>
    </section>
</form>
<?= $this->endSection() ?>
