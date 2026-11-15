<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?php $types = \App\Controllers\Alumni\Jobs::TYPES; ?>
<section class="mx-auto grid max-w-6xl gap-10 px-4 py-14 lg:grid-cols-[1fr_20rem]">
    <article>
        <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-1.5 text-[12.5px] text-[#8a8378]"><a href="<?= site_url('/') ?>" class="hover:text-brand-800">Home</a><?= icon('chevron-right', 'text-[12px]') ?><a href="<?= site_url('careers') ?>" class="hover:text-brand-800">Careers</a></nav>
        <p class="eyebrow"><?= esc($j->company) ?></p>
        <h1 class="mt-3 font-serif text-4xl leading-tight font-semibold text-brand-900"><?= esc($j->title) ?></h1>
        <div class="mt-4 flex flex-wrap gap-2"><span class="badge-navy"><?= icon('map-pin') ?><?= esc($j->location) ?></span><span class="badge-gray"><?= esc($types[$j->employment_type]) ?></span><?php if ($j->industry): ?><span class="badge-gray"><?= esc($j->industry) ?></span><?php endif ?></div>
        <div class="mt-8 text-[16px] leading-[1.8] whitespace-pre-line text-[#2f2a22]"><?= esc($j->description) ?></div>
    </article>
    <aside class="card-pad self-start">
        <p class="font-semibold text-brand-900">How to apply</p>
        <?php if ($j->apply_url): ?><a href="<?= esc($j->apply_url, 'attr') ?>" target="_blank" rel="noopener noreferrer nofollow" class="btn-primary mt-3 w-full"><?= icon('external-link') ?>Apply online</a><?php endif ?>
        <?php if ($j->apply_email): ?><a href="mailto:<?= esc($j->apply_email, 'attr') ?>" class="btn-secondary mt-2 w-full"><?= icon('mail') ?>Email application</a><?php endif ?>
        <p class="mt-4 text-xs text-[#8a8378]"><?= icon('shield-check') ?> Never pay a fee to apply. Report suspicious posts to the Alumni Office.</p>
    </aside>
</section>
<?= $this->endSection() ?>
