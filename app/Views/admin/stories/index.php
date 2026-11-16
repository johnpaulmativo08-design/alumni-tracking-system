<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/stories/new') ?>" class="btn-primary"><?= icon('plus') ?>New story</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if (! $rows): ?>
    <?= empty_state('award', 'Tell your first alumni story', 'Stories appear on the public website and in the alumni portal.', '<a href="' . site_url('admin/stories/new') . '" class="btn-primary">Write a story</a>') ?>
<?php else: ?>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($rows as $s): ?>
            <article class="widget">
                <div class="photo h-40"><img src="<?= story_img($s->image_path, (int) $s->id) ?>" alt="">
                    <div class="absolute top-3 left-3 z-[1] flex gap-1.5"><?= status_badge($s->status) ?><?php if ($s->is_featured): ?><span class="badge-gold"><?= icon('star') ?>Featured</span><?php endif ?></div>
                </div>
                <div class="widget-body">
                    <p class="text-xs font-semibold tracking-wide text-gold-700 uppercase"><?= esc($s->program ?? 'Alumni') ?><?= $s->batch_year ? ' · ' . esc($s->batch_year) : '' ?></p>
                    <p class="mt-1 font-serif text-lg leading-snug font-semibold text-brand-900"><?= esc($s->title) ?></p>
                    <p class="mt-1 line-clamp-2 text-sm text-[#4d5869]"><?= esc($s->excerpt) ?></p>
                </div>
                <div class="widget-foot">
                    <a href="<?= site_url("admin/stories/{$s->id}/edit") ?>" class="btn-primary btn-sm"><?= icon('pencil') ?>Edit</a>
                    <?php if ($s->status === 'published'): ?><a href="<?= site_url('stories/' . $s->slug) ?>" target="_blank" class="btn-secondary btn-sm"><?= icon('external-link') ?>View on site</a><?php endif ?>
                    <form method="post" action="<?= site_url("admin/stories/{$s->id}/delete") ?>" class="ml-auto"><?= csrf_field() ?><button class="btn-ghost btn-sm !text-[#8a2a24]" data-confirm="Delete this story?"><?= icon('trash') ?></button></form>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
