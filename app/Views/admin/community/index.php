<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $kinds = \App\Controllers\Alumni\Community::KINDS; ?>
<div class="mb-5 flex flex-wrap gap-1 border-b-[1.5px] border-sand">
    <?php foreach (['reported' => ['Reported', 'flag'], 'all' => ['All visible', 'messages'], 'hidden' => ['Hidden', 'eye-off']] as $k => [$l, $ic]): ?>
        <a href="<?= site_url('admin/community?view=' . $k) ?>" class="tab <?= $view === $k ? 'tab-active' : '' ?>"><?= icon($ic) ?><?= $l ?> <span class="badge-gray ml-1 !px-1.5"><?= (int) $counts[$k] ?></span></a>
    <?php endforeach ?>
</div>
<?php if (! $rows): ?>
    <?= empty_state($view === 'reported' ? 'mood-smile' : 'messages', $view === 'reported' ? 'No reported posts' : 'Nothing here', $view === 'reported' ? 'The community is behaving. Reported posts will appear here.' : '') ?>
<?php else: ?>
    <div class="space-y-3">
        <?php foreach ($rows as $p): ?>
            <article class="rounded-xl border-[1.5px] bg-white p-5 <?= $p->report_count ? 'border-[#efc9c4]' : 'border-sand' ?>">
                <div class="flex flex-wrap items-start gap-3">
                    <?= initials_avatar($p->first_name, $p->last_name, 'h-10 w-10 text-sm') ?>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-brand-900"><a href="<?= site_url('admin/alumni/' . $p->author_id) ?>" class="hover:underline"><?= esc("{$p->first_name} {$p->last_name}") ?></a> <span class="text-sm font-normal text-[#6b7585]">· <?= esc($p->program) ?> <?= esc($p->batch_year) ?> · <?= esc(time_ago($p->created_at)) ?></span></p>
                        <p class="mt-2 whitespace-pre-line text-[#1e2735]"><?= esc($p->body) ?></p>
                        <?php if ($p->report_count): ?><p class="mt-2 text-sm text-[#8a2a24]"><?= icon('flag') ?> Reported <?= (int) $p->report_count ?>×<?= $p->reasons ? ': ' . esc($p->reasons) : '' ?></p><?php endif ?>
                    </div>
                    <span class="badge-gray"><?= icon($kinds[$p->kind][1]) ?><?= $kinds[$p->kind][0] ?></span>
                </div>
                <div class="mt-4 flex flex-wrap justify-end gap-2">
                    <?php if ($p->status === 'visible'): ?>
                        <?php if ($p->report_count): ?><form method="post" action="<?= site_url("admin/community/{$p->id}/restore") ?>"><?= csrf_field() ?><button class="btn-secondary btn-sm"><?= icon('check') ?>Keep and clear reports</button></form><?php endif ?>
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
