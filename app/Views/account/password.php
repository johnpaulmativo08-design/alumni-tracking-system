<?= $this->extend($layout) ?>
<?= $this->section('content') ?>
<?php $input = 'input'; ?>
<div class="max-w-md">
    <h2 class="page-title">Change password</h2>
    <?php if ($viaLink): ?>
        <p class="mt-1 text-sm text-stone-500">You signed in with an email link. Set a new password now.</p>
    <?php endif ?>
    <form method="post" action="<?= site_url('account/password') ?>" class="mt-6 space-y-4 card-pad">
        <?= csrf_field() ?>
        <?php if (! $viaLink): ?>
            <div>
                <label for="current_password" class="label">Current password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password" required class="<?= $input ?>">
            </div>
        <?php endif ?>
        <div>
            <label for="password" class="label">New password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required class="<?= $input ?>">
        </div>
        <div>
            <label for="password_confirm" class="label">Confirm new password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
        </div>
        <button class="btn-primary w-full py-3">Save password</button>
    </form>
</div>
<?= $this->endSection() ?>
