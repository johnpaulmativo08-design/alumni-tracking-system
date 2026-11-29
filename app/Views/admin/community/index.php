<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$kinds = \App\Controllers\Alumni\Community::KINDS;
$chip  = ['update' => 'bg-brand-50 text-brand-700 ring-brand-200', 'achievement' => 'bg-gold-100 text-gold-800 ring-gold-300', 'question' => 'bg-violet-50 text-violet-700 ring-violet-200', 'opportunity' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'];
$tabs  = ['reported' => ['Reported', 'flag'], 'all' => ['All visible', 'messages'], 'hidden' => ['Hidden', 'eye-off']];
?>
<?= summary_strip([
    ['flag', (int) $counts['reported'], 'Reported — needs a decision', (int) $counts['reported'] ? 'red' : 'green'],
    ['messages', (int) $counts['all'], 'Visible posts', 'brand'],
    ['eye-off', (int) $counts['hidden'], 'Hidden by moderators', 'violet'],
]) ?>
<?= pill_tabs(array_map(static fn ($k, $t) => [site_url('admin/community?view=' . $k), $t[0], $t[1], $counts[$k], $view === $k], array_keys($tabs), $tabs), 'Moderation view') ?>
<?php if (! $rows): ?>
    <?= empty_state($view === 'reported' ? 'mood-smile' : 'messages', $view === 'reported' ? 'No reported posts' : 'Nothing here', $view === 'reported' ? 'The community is behaving. Reported posts will appear here.' : '') ?>
<?php else: ?>
    <div class="mx-auto max-w-3xl space-y-4">
        <?php foreach ($rows as $i => $p): $flagged = (int) $p->report_count > 0 && $p->status === 'visible'; ?>
            <article class="enter overflow-hidden rounded-2xl border-[1.5px] bg-white shadow-[var(--shadow-card)] <?= $flagged ? 'border-[#e3a59e]' : 'border-sand' ?>" style="animation-delay: <?= min($i, 8) * 40 ?>ms">
                <?php if ($flagged): ?>
                    <div class="flex flex-wrap items-center gap-2 bg-[#f8e7e5] px-5 py-2.5 text-sm text-[#8a2a24]">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-[#b4483e] text-white"><?= icon('flag') ?></span>
                        <span class="font-semibold">Reported <?= (int) $p->report_count ?>×</span>
                        <?php if ($p->reasons): ?><span>— <?= esc($p->reasons) ?></span><?php endif ?>
                    </div>
                <?php elseif ($p->status !== 'visible'): ?>
                    <div class="flex items-center gap-2 bg-[#eef1f5] px-5 py-2.5 text-sm font-semibold text-[#4d5869]"><?= icon('eye-off') ?>Hidden from the community feed</div>
                <?php endif ?>
                <div class="p-5">
                    <div class="flex items-start gap-3">
                        <?= initials_avatar($p->first_name, $p->last_name, 'h-11 w-11 text-sm') ?>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-brand-900"><a href="<?= site_url('admin/alumni/' . $p->author_id) ?>" class="hover:underline"><?= esc("{$p->first_name} {$p->last_name}") ?></a></p>
                            <p class="text-xs text-[#6b7585]"><?= esc($p->program) ?> · Batch <?= esc($p->batch_year) ?> · <?= esc(time_ago($p->created_at)) ?></p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 <?= $chip[$p->kind] ?>"><?= icon($kinds[$p->kind][1]) ?><?= $kinds[$p->kind][0] ?></span>
                    </div>
                    <blockquote class="mt-4 rounded-xl border-l-4 bg-[#f8fafc] px-4 py-3 text-[15px] leading-relaxed whitespace-pre-line text-[#1e2735] <?= $flagged ? 'border-[#b4483e]' : 'border-brand-300' ?>"><?= esc($p->body) ?></blockquote>
                </div>
                <div class="flex flex-wrap items-center justify-end gap-2 border-t-[1.5px] border-sand bg-[#f8fafc] px-5 py-3">
                    <?php if ($p->status === 'visible'): ?>
                        <?php if ($p->report_count): ?><form method="post" action="<?= site_url("admin/community/{$p->id}/restore") ?>"><?= csrf_field() ?><button class="btn-success btn-sm"><?= icon('check') ?>Keep and clear reports</button></form><?php endif ?>
                        <form method="post" action="<?= site_url("admin/community/{$p->id}/hide") ?>"><?= csrf_field() ?><button class="btn-primary btn-sm"><?= icon('eye-off') ?>Hide post</button></form>
                    <?php else: ?>
                        <form method="post" action="<?= site_url("admin/community/{$p->id}/restore") ?>"><?= csrf_field() ?><button class="btn-secondary btn-sm"><?= icon('eye') ?>Restore</button></form>
                    <?php endif ?>
                    <form method="post" action="<?= site_url("admin/community/{$p->id}/delete") ?>"><?= csrf_field() ?><button class="btn-danger btn-sm" data-confirm="Delete this post permanently?"><?= icon('trash') ?>Delete</button></form>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
