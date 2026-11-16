<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'graduation', 'eyebrow' => 'Alumni stories', 'heading' => 'Where a Northbridge degree can take you', 'text' => 'Graduates in classrooms, hospitals, boardrooms and communities — told in their own words.']) ?>
<section class="mx-auto max-w-7xl px-4 py-16">
    <?php if (! $stories): ?>
        <?= empty_state('award', 'Stories are on their way', 'The Alumni Office is gathering stories from our graduates.') ?>
    <?php else: ?>
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($stories as $i => $s): ?>
                <a href="<?= site_url('stories/' . $s->slug) ?>" class="group <?= $i === 0 ? 'md:col-span-2 lg:col-span-2' : '' ?>">
                    <div class="photo <?= $i === 0 ? 'aspect-[16/8]' : 'aspect-[4/3]' ?> rounded-xl"><img src="<?= story_img($s->image_path, (int) $s->id) ?>" alt=""></div>
                    <p class="mt-4 text-xs font-semibold tracking-[0.14em] text-gold-600 uppercase"><?= esc($s->program ?? 'Alumni') ?><?= $s->batch_year ? ' · Batch ' . esc($s->batch_year) : '' ?></p>
                    <h2 class="mt-1 font-serif <?= $i === 0 ? 'text-3xl' : 'text-xl' ?> leading-snug font-semibold text-brand-900 group-hover:underline"><?= esc($s->title) ?></h2>
                    <p class="mt-2 line-clamp-3 text-[#4d5869]"><?= esc($s->excerpt) ?></p>
                    <span class="go mt-3">Read story <?= icon('arrow-right') ?></span>
                </a>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
