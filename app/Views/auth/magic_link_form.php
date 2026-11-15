<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Forgot password<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="text-2xl font-bold tracking-tight text-slate-900">Forgot your password?</h1>
<p class="mt-1 text-sm text-slate-500">We'll email you a one-time login link. You can set a new password after logging in.</p>

<div class="mt-6"><?= view('partials/flash') ?></div>

<form action="<?= url_to('magic-link') ?>" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" value="<?= esc(old('email', auth()->user()->email ?? null)) ?>" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none">
    </div>
    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-medium text-white hover:bg-brand-700">Send login link</button>
</form>

<p class="mt-6 text-center text-sm"><a href="<?= url_to('login') ?>" class="font-medium text-brand-600 hover:underline">Back to log in</a></p>
<?= $this->endSection() ?>
