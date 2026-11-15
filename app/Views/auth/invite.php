<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Set your password<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="text-2xl font-bold tracking-tight text-slate-900">Set your password</h1>
<p class="mt-1 text-sm text-slate-500">Your alumni account for <span class="font-medium text-slate-700"><?= esc($email) ?></span> is ready.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<?php $input = 'w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none'; ?>
<form action="<?= site_url('invite/' . $token) ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="password" class="mb-1 block text-sm font-medium">New password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required class="<?= $input ?>">
    </div>
    <div>
        <label for="password_confirm" class="mb-1 block text-sm font-medium">Confirm password</label>
        <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
    </div>
    <label class="flex items-start gap-3 rounded-lg bg-slate-50 p-3 text-sm">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600">
        <span>I have read the <a href="<?= site_url('privacy') ?>" target="_blank" class="font-medium text-brand-600 hover:underline">Data Privacy Notice</a> and allow Northbridge State University to process my personal data for alumni tracking (RA 10173).</span>
    </label>
    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-medium text-white hover:bg-brand-700">Set password and continue</button>
</form>
<?= $this->endSection() ?>
