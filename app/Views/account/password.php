<?= $this->extend($layout) ?>
<?= $this->section('content') ?>
<?php $input = 'w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none'; ?>
<div class="max-w-md">
    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Change password</h2>
    <?php if ($viaLink): ?>
        <p class="mt-1 text-sm text-slate-500">You signed in with an email link. Set a new password now.</p>
    <?php endif ?>
    <form method="post" action="<?= site_url('account/password') ?>" class="mt-6 space-y-4 rounded-xl border border-slate-200 bg-white p-5">
        <?= csrf_field() ?>
        <?php if (! $viaLink): ?>
            <div>
                <label for="current_password" class="mb-1 block text-sm font-medium">Current password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password" required class="<?= $input ?>">
            </div>
        <?php endif ?>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium">New password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required class="<?= $input ?>">
        </div>
        <div>
            <label for="password_confirm" class="mb-1 block text-sm font-medium">Confirm new password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
        </div>
        <button class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-medium text-white hover:bg-brand-700">Save password</button>
    </form>
</div>
<?= $this->endSection() ?>
