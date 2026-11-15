<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Forgot password<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="page-title">Forgot your password?</h1>
<p class="mt-1 text-sm text-stone-500">We'll email you a one-time login link. You can set a new password after logging in.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<form action="<?= url_to('magic-link') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="email" class="label">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" value="<?= esc(old('email', auth()->user()->email ?? null)) ?>" required
               class="input">
    </div>
    <button type="submit" class="btn-primary w-full py-3">Send login link</button>
</form>

<p class="mt-6 text-center text-sm"><a href="<?= url_to('login') ?>" class="font-medium text-brand-700 underline-offset-2 hover:underline">Back to log in</a></p>
<?= $this->endSection() ?>
