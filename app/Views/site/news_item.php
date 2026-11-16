<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<article class="mx-auto max-w-3xl px-4 py-14">
    <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-1.5 text-[12.5px] text-[#6b7585]"><a href="<?= site_url('/') ?>" class="hover:text-brand-800">Home</a><?= icon('chevron-right', 'text-[12px]') ?><a href="<?= site_url('news') ?>" class="hover:text-brand-800">News</a></nav>
    <p class="eyebrow">From the Office of Alumni Affairs · <?= esc(date('F j, Y', strtotime($a->published_at))) ?></p>
    <h1 class="mt-4 font-serif text-4xl leading-tight font-semibold text-brand-900"><?= esc($a->title) ?></h1>
    <div class="rule-gold mt-6"></div>
    <div class="mt-8 text-[17px] leading-[1.85] whitespace-pre-line text-[#1e2735]"><?= esc($a->body) ?></div>
    <a href="<?= site_url('news') ?>" class="go mt-10"><?= icon('arrow-left') ?> All news</a>
</article>
<?= $this->endSection() ?>
