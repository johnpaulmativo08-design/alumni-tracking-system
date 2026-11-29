<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Set your password<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="page-title">Set your password</h1>
<p class="mt-1 text-sm text-stone-500">Your alumni account for <span class="font-medium text-stone-700"><?= esc($email) ?></span> is ready.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<?php $input = 'input'; ?>
<form action="<?= site_url('invite/' . $token) ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="password" class="label">New password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required class="<?= $input ?>">
    </div>
    <div>
        <label for="password_confirm" class="label">Confirm password</label>
        <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
    </div>
    <label class="flex items-start gap-3 rounded-xl border-[1.5px] border-sand bg-cream p-3 text-sm">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 rounded border-sand accent-brand-800">
        <span>I have read the <a href="<?= site_url('privacy') ?>" target="_blank" class="font-medium text-brand-700 underline-offset-2 hover:underline">Data Privacy Notice</a> and allow Northbridge State University to process my personal data for alumni tracking (RA 10173).</span>
    </label>
    <button type="submit" class="btn-primary w-full py-3">Set password and continue</button>
</form>
<?= $this->endSection() ?>
