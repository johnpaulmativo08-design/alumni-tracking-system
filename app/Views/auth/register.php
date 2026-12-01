<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Register<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?php if (\App\Libraries\EasyMode::on()): ?>
    <?php $programs = array_column(db_connect()->table('programs')->where('is_active', 1)->orderBy('code')->get()->getResultArray(), 'code', 'id'); ?>
    <span class="badge-amber"><?= icon('flask') ?>Test mode — no checks</span>
    <h1 class="page-title mt-2">Create a test account</h1>
    <p class="mt-1 text-sm text-stone-500">Any name and email work. You'll be signed in right away as a verified alumnus.</p>
    <div class="mt-6"><?= view('partials/flash') ?></div>
    <form action="<?= url_to('register') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="first_name" class="label">First name</label><input id="first_name" name="first_name" value="<?= esc(old('first_name') ?? '') ?>" required class="input"></div>
            <div><label for="last_name" class="label">Last name</label><input id="last_name" name="last_name" value="<?= esc(old('last_name') ?? '') ?>" required class="input"></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="program_id" class="label">Program</label><select id="program_id" name="program_id" required class="input"><?php foreach ($programs as $id => $code): ?><option value="<?= $id ?>" <?= (string) old('program_id') === (string) $id ? 'selected' : '' ?>><?= esc($code) ?></option><?php endforeach ?></select></div>
            <div><label for="batch_year" class="label">Batch</label><input id="batch_year" name="batch_year" type="number" min="1950" max="<?= date('Y') ?>" value="<?= esc(old('batch_year') ?? '2024') ?>" required class="input"></div>
        </div>
        <div><label for="email" class="label">Email</label><input type="email" id="email" name="email" value="<?= esc(old('email') ?? '') ?>" required class="input" placeholder="test1@example.test"></div>
        <div><label for="password" class="label">Password</label><input type="password" id="password" name="password" minlength="4" required class="input" placeholder="At least 4 characters"></div>
        <button type="submit" class="btn-primary w-full py-3">Create and sign in</button>
    </form>
    <p class="mt-6 text-center text-sm text-stone-500">Already have one? <a href="<?= url_to('login') ?>" class="font-medium text-brand-700 hover:underline">Log in</a></p>
<?= $this->endSection() ?>
<?php return; endif ?>
<h1 class="page-title">Create your alumni account</h1>
<p class="mt-1 text-sm text-stone-500">We match your student number and birthdate with the Registrar's list of graduates, then the Alumni Office verifies your account.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<?php $input = 'input'; ?>
<form action="<?= url_to('register') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="student_no" class="label">Student number</label>
            <input type="text" id="student_no" name="student_no" value="<?= esc(old('student_no')) ?>" placeholder="2018-00123" required
                   pattern="\d{4}-\d{5}" title="Format: 2018-00123" class="<?= $input ?>">
        </div>
        <div>
            <label for="birthdate" class="label">Birthdate</label>
            <input type="date" id="birthdate" name="birthdate" value="<?= esc(old('birthdate')) ?>" max="<?= date('Y-m-d') ?>" required class="<?= $input ?>">
        </div>
    </div>
    <div>
        <label for="email" class="label">Email</label>
        <input type="email" id="email" name="email" inputmode="email" autocomplete="email" value="<?= esc(old('email')) ?>" required class="<?= $input ?>">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="label">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required class="<?= $input ?>">
        </div>
        <div>
            <label for="password_confirm" class="label">Confirm password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required class="<?= $input ?>">
        </div>
    </div>
    <p class="-mt-2 text-xs text-stone-500">At least 8 characters. Avoid common passwords and your name.</p>

    <label class="flex items-start gap-3 rounded-xl border-[1.5px] border-sand bg-cream p-3 text-sm">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 rounded border-sand accent-brand-800" <?= old('consent') ? 'checked' : '' ?>>
        <span>I have read the <a href="<?= site_url('privacy') ?>" target="_blank" class="font-medium text-brand-700 underline-offset-2 hover:underline">Data Privacy Notice</a> and allow Northbridge State University to process my personal data for alumni tracking, in line with the Data Privacy Act of 2012 (RA 10173).</span>
    </label>

    <button type="submit" class="btn-primary w-full py-3">Create account</button>
</form>

<p class="mt-6 text-center text-sm text-stone-500">Already have an account? <a href="<?= url_to('login') ?>" class="font-medium text-brand-700 underline-offset-2 hover:underline">Log in</a></p>
<?= $this->endSection() ?>
