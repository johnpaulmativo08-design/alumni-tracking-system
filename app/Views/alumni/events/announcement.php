<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('alumni/events') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Events and news</a>
<article class="card-pad mx-auto max-w-3xl sm:p-10">
    <p class="eyebrow">From the Alumni Office · <?= esc(date('F j, Y', strtotime($a->published_at))) ?></p>
    <h2 class="page-title mt-2"><?= esc($a->title) ?></h2>
    <div class="mt-6 leading-relaxed whitespace-pre-line text-stone-700"><?= esc($a->body) ?></div>
</article>
<?= $this->endSection() ?>
