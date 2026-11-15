<?php /** @var string $img @var string $eyebrow @var string $heading @var ?string $text */ ?>
<section class="photo photo-shade-left relative">
    <img src="<?= campus_img($img) ?>" alt="" class="absolute inset-0">
    <?php if (is_placeholder_img($img)): ?><span class="placeholder-note">Illustration — replace with official photo</span><?php endif ?>
    <div class="relative z-[1] mx-auto max-w-7xl px-4 py-16 text-white sm:py-20">
        <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-1.5 text-[12.5px] text-brand-200"><a href="<?= site_url('/') ?>" class="hover:text-white">Home</a><?= icon('chevron-right', 'text-[12px]') ?><span class="text-white"><?= esc($crumb ?? $heading) ?></span></nav>
        <p class="eyebrow !text-gold-300"><?= esc($eyebrow) ?></p>
        <h1 class="mt-3 max-w-3xl font-serif text-4xl leading-tight font-semibold sm:text-5xl"><?= esc($heading) ?></h1>
        <?php if (! empty($text)): ?><p class="mt-4 max-w-2xl text-lg text-brand-100"><?= esc($text) ?></p><?php endif ?>
    </div>
</section>
