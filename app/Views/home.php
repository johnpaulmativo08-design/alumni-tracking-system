<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="max-w-2xl">
    <p class="text-sm font-medium uppercase tracking-wide text-brand-600">Alumni Tracking System</p>
    <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-900">Stay connected with Northbridge State University</h1>
    <p class="mt-4 text-lg text-slate-600">Update your profile and career, answer the graduate tracer survey, and join alumni events.</p>
    <div class="mt-8 flex gap-3">
        <a href="<?= site_url('register') ?>" class="rounded-lg bg-brand-600 px-5 py-3 font-medium text-white hover:bg-brand-700">Create an account</a>
        <a href="<?= site_url('login') ?>" class="rounded-lg border border-slate-300 bg-white px-5 py-3 font-medium hover:bg-slate-100">Log in</a>
    </div>
</section>
<?= $this->endSection() ?>
