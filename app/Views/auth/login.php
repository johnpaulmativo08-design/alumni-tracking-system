<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Log in<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="page-title">Welcome back</h1>
<p class="mt-1 text-sm text-stone-500">Log in to your alumni or staff account.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<form action="<?= url_to('login') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="email" class="label">Email</label>
        <input type="email" id="email" name="email" inputmode="email" autocomplete="email" value="<?= esc(old('email')) ?>" required
               class="input">
    </div>
    <div>
        <label for="password" class="label">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required
               class="input">
    </div>
    <div class="flex items-center justify-between text-sm">
        <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-sand accent-brand-800" <?= old('remember') ? 'checked' : '' ?>>
                Remember me
            </label>
        <?php endif ?>
        <?php if (setting('Auth.allowMagicLinkLogins')): ?>
            <a href="<?= url_to('magic-link') ?>" class="font-medium text-brand-700 underline-offset-2 hover:underline">Forgot password?</a>
        <?php endif ?>
    </div>
    <button type="submit" class="btn-primary w-full py-3">Log in</button>
</form>

<?php if (setting('Auth.allowRegistration')): ?>
    <p class="mt-6 text-center text-sm text-stone-500">New here? <a href="<?= url_to('register') ?>" class="font-medium text-brand-700 underline-offset-2 hover:underline">Create an alumni account</a></p>
<?php endif ?>
<?= $this->endSection() ?>
