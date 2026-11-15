<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Register<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="text-2xl font-bold tracking-tight text-slate-900">Create your alumni account</h1>
<p class="mt-1 text-sm text-slate-500">The alumni office verifies every account against the registrar's graduate list.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<?php $input = 'w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none'; ?>
<form action="<?= url_to('register') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" inputmode="email" autocomplete="email" value="<?= esc(old('email')) ?>" required class="<?= $input ?>">
    </div>
    <div>
        <label for="username" class="mb-1 block text-sm font-medium">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" value="<?= esc(old('username')) ?>" required class="<?= $input ?>">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="mb-1 block text-sm font-medium">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required class="<?= $input ?>">
        </div>
        <div>
            <label for="password_confirm" class="mb-1 block text-sm font-medium">Confirm password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
        </div>
    </div>
    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-medium text-white hover:bg-brand-700 focus:ring-2 focus:ring-brand-100 focus:outline-none">Create account</button>
</form>

<p class="mt-6 text-center text-sm text-slate-500">Already have an account? <a href="<?= url_to('login') ?>" class="font-medium text-brand-600 hover:underline">Log in</a></p>
<?= $this->endSection() ?>
