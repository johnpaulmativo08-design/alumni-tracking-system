<?php /** @var string $eyebrow @var string $heading @var ?string $text @var ?string $link @var ?string $linkLabel @var bool $light */ $light ??= false; ?>
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="max-w-2xl">
        <p class="eyebrow <?= $light ? '!text-gold-300' : '' ?>"><?= esc($eyebrow) ?></p>
        <h2 class="mt-2 font-serif text-3xl leading-tight font-semibold sm:text-[2.4rem] <?= $light ? 'text-white' : 'text-brand-900' ?>"><?= esc($heading) ?></h2>
        <?php if (! empty($text)): ?><p class="mt-3 <?= $light ? 'text-brand-100' : 'text-[#5f594e]' ?>"><?= esc($text) ?></p><?php endif ?>
    </div>
    <?php if (! empty($link)): ?><a href="<?= site_url($link) ?>" class="go <?= $light ? '!text-gold-300' : '' ?>"><?= esc($linkLabel ?? 'View all') ?><?= icon('arrow-right') ?></a><?php endif ?>
</div>
