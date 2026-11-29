<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'hall', 'eyebrow' => 'Newsroom', 'heading' => 'News and announcements', 'text' => 'Updates from the Office of Alumni Affairs and Northbridge State University.']) ?>
<section class="mx-auto max-w-5xl px-4 py-14">
    <?php if (! $items): ?><?= empty_state('news', 'No news yet') ?><?php endif ?>
    <?php foreach ($items as $i => $n): ?>
        <?php if ($i === 0): ?>
            <a href="<?= site_url('news/' . $n->id) ?>" class="group mb-10 grid overflow-hidden rounded-xl border-[1.5px] border-sand bg-white md:grid-cols-2">
                <div class="photo aspect-[16/10] md:aspect-auto"><img src="<?= campus_img(['hall', 'graduation', 'reunion', 'library'][$n->id % 4]) ?>" alt=""></div>
                <div class="p-8">
                    <p class="text-sm font-semibold text-gold-700"><?= $n->is_pinned ? 'Featured · ' : '' ?><?= esc(date('F j, Y', strtotime($n->published_at))) ?></p>
                    <h2 class="mt-2 font-serif text-3xl leading-tight font-semibold text-brand-900 group-hover:underline"><?= esc($n->title) ?></h2>
                    <p class="mt-3 line-clamp-4 text-[#4d5869]"><?= esc($n->body) ?></p>
                    <span class="go mt-4">Read more <?= icon('arrow-right') ?></span>
                </div>
            </a>
            <div class="divide-y-[1.5px] divide-sand border-y-[1.5px] border-sand">
        <?php else: ?>
            <a href="<?= site_url('news/' . $n->id) ?>" class="group grid gap-1 py-6 sm:grid-cols-[9rem_1fr]">
                <p class="text-sm font-semibold text-gold-700"><?= esc(date('M j, Y', strtotime($n->published_at))) ?></p>
                <div><p class="font-serif text-xl font-semibold text-brand-900 group-hover:underline"><?= esc($n->title) ?></p><p class="mt-1 line-clamp-2 text-sm text-[#4d5869]"><?= esc($n->body) ?></p></div>
            </a>
        <?php endif ?>
    <?php endforeach ?>
    <?php if ($items): ?></div><?php endif ?>
</section>
<?= $this->endSection() ?>
