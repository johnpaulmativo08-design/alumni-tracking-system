<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Check your email<?= $this->endSection() ?>

<?= $this->section('main') ?>
<h1 class="page-title">Check your email</h1>
<p class="mt-3 text-sm text-stone-600"><?= lang('Auth.magicLinkDetails', [setting('Auth.magicLinkLifetime') / 60]) ?></p>
<p class="mt-6 text-center text-sm"><a href="<?= url_to('login') ?>" class="font-medium text-brand-700 underline-offset-2 hover:underline">Back to log in</a></p>
<?= $this->endSection() ?>
