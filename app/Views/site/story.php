<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<article>
    <header class="mx-auto max-w-3xl px-4 pt-14 text-center">
        <nav aria-label="Breadcrumb" class="mb-6 flex items-center justify-center gap-1.5 text-[12.5px] text-[#6b7585]"><a href="<?= site_url('/') ?>" class="hover:text-brand-800">Home</a><?= icon('chevron-right', 'text-[12px]') ?><a href="<?= site_url('stories') ?>" class="hover:text-brand-800">Alumni stories</a></nav>
        <p class="eyebrow justify-center"><?= esc($s->program_name ?? 'Alumni story') ?><?= $s->batch_year ? ' · Batch ' . esc($s->batch_year) : '' ?></p>
        <h1 class="mt-4 font-serif text-4xl leading-tight font-semibold text-brand-900 sm:text-5xl"><?= esc($s->title) ?></h1>
        <p class="lead mt-5"><?= esc($s->excerpt) ?></p>
        <?php if ($s->person_name): ?><p class="mt-6 text-sm"><span class="font-semibold text-brand-900"><?= esc($s->person_name) ?></span><?= $s->person_role ? ' · ' . esc($s->person_role) : '' ?></p><?php endif ?>
    </header>
    <div class="mx-auto mt-10 max-w-5xl px-4"><div class="photo aspect-[16/8] rounded-xl"><img src="<?= story_img($s->image_path, (int) $s->id) ?>" alt=""></div></div>
    <div class="mx-auto max-w-2xl px-4 py-12 text-[17px] leading-[1.85] whitespace-pre-line text-[#1e2735] first-letter:float-left first-letter:mr-2 first-letter:font-serif first-letter:text-6xl first-letter:leading-none first-letter:text-brand-800"><?= esc($s->body) ?></div>
    <p class="mx-auto max-w-2xl px-4 text-sm text-[#6b7585]">Published <?= esc(date('F j, Y', strtotime($s->published_at))) ?> by the Office of Alumni Affairs</p>
</article>
<?php if ($more): ?>
<section class="mx-auto mt-16 max-w-7xl border-t-[1.5px] border-sand px-4 pt-12">
    <p class="eyebrow">More stories</p>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        <?php foreach ($more as $m): ?>
            <a href="<?= site_url('stories/' . $m->slug) ?>" class="group"><div class="photo aspect-[4/3] rounded-xl"><img src="<?= story_img($m->image_path, (int) $m->id) ?>" alt=""></div><p class="mt-3 font-serif text-lg leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($m->title) ?></p></a>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
