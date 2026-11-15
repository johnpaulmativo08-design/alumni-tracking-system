<?php
/** @var int $page @var int $pages @var int $total */
if ($pages <= 1) {
    return;
}
$q    = service('request')->getGet();
$link = static function (int $p) use ($q) { $q['page'] = $p; return current_url() . '?' . http_build_query($q); };
?>
<nav class="mt-4 flex items-center justify-between text-sm" aria-label="Pages">
    <p class="text-slate-500">Page <?= $page ?> of <?= $pages ?> · <?= number_format($total) ?> total</p>
    <div class="flex gap-2">
        <?php if ($page > 1): ?><a href="<?= esc($link($page - 1), 'attr') ?>" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-50">← Previous</a><?php endif ?>
        <?php if ($page < $pages): ?><a href="<?= esc($link($page + 1), 'attr') ?>" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-50">Next →</a><?php endif ?>
    </div>
</nav>
