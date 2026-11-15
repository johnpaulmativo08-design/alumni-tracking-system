<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Log in<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="text-2xl font-bold tracking-tight text-slate-900">Welcome back</h1>
<p class="mt-1 text-sm text-slate-500">Log in to your alumni or staff account.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<form action="<?= url_to('login') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" inputmode="email" autocomplete="email" value="<?= esc(old('email')) ?>" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none">
    </div>
    <div>
        <label for="password" class="mb-1 block text-sm font-medium">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none">
    </div>
    <div class="flex items-center justify-between text-sm">
        <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600" <?= old('remember') ? 'checked' : '' ?>>
                Remember me
            </label>
        <?php endif ?>
        <?php if (setting('Auth.allowMagicLinkLogins')): ?>
            <a href="<?= url_to('magic-link') ?>" class="font-medium text-brand-600 hover:underline">Forgot password?</a>
        <?php endif ?>
    </div>
    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-medium text-white hover:bg-brand-700 focus:ring-2 focus:ring-brand-100 focus:outline-none">Log in</button>
</form>

<?php if (setting('Auth.allowRegistration')): ?>
    <p class="mt-6 text-center text-sm text-slate-500">New here? <a href="<?= url_to('register') ?>" class="font-medium text-brand-600 hover:underline">Create an alumni account</a></p>
<?php endif ?>
<?= $this->endSection() ?>
