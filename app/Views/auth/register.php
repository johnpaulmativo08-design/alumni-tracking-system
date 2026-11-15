<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Register<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="text-2xl font-bold tracking-tight text-slate-900">Create your alumni account</h1>
<p class="mt-1 text-sm text-slate-500">We match your student number and birthdate with the Registrar's list of graduates, then the Alumni Office verifies your account.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<?php $input = 'w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none'; ?>
<form action="<?= url_to('register') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="student_no" class="mb-1 block text-sm font-medium">Student number</label>
            <input type="text" id="student_no" name="student_no" value="<?= esc(old('student_no')) ?>" placeholder="2018-00123" required
                   pattern="\d{4}-\d{5}" title="Format: 2018-00123" class="<?= $input ?>">
        </div>
        <div>
            <label for="birthdate" class="mb-1 block text-sm font-medium">Birthdate</label>
            <input type="date" id="birthdate" name="birthdate" value="<?= esc(old('birthdate')) ?>" max="<?= date('Y-m-d') ?>" required class="<?= $input ?>">
        </div>
    </div>
    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" inputmode="email" autocomplete="email" value="<?= esc(old('email')) ?>" required class="<?= $input ?>">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="mb-1 block text-sm font-medium">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required class="<?= $input ?>">
        </div>
        <div>
            <label for="password_confirm" class="mb-1 block text-sm font-medium">Confirm password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
        </div>
    </div>
    <p class="-mt-2 text-xs text-slate-500">At least 8 characters. Avoid common passwords and your name.</p>

    <label class="flex items-start gap-3 rounded-lg bg-slate-50 p-3 text-sm">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600" <?= old('consent') ? 'checked' : '' ?>>
        <span>I have read the <a href="<?= site_url('privacy') ?>" target="_blank" class="font-medium text-brand-600 hover:underline">Data Privacy Notice</a> and allow Northbridge State University to process my personal data for alumni tracking, in line with the Data Privacy Act of 2012 (RA 10173).</span>
    </label>

    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-medium text-white hover:bg-brand-700 focus:ring-2 focus:ring-brand-100 focus:outline-none">Create account</button>
</form>

<p class="mt-6 text-center text-sm text-slate-500">Already have an account? <a href="<?= url_to('login') ?>" class="font-medium text-brand-600 hover:underline">Log in</a></p>
<?= $this->endSection() ?>
