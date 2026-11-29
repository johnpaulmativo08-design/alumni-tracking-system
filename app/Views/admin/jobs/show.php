<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$tiles  = ['bg-brand-700 text-white', 'bg-gold-500 text-brand-900', 'bg-emerald-600 text-white', 'bg-violet-600 text-white', 'bg-[#b4483e] text-white', 'bg-brand-400 text-white'];
$tile   = $tiles[crc32((string) $j->company) % count($tiles)];
$labels = ['pending' => 'In review', 'approved' => 'Live', 'rejected' => 'Rejected', 'closed' => 'Closed'];
?>
<a href="<?= site_url('admin/jobs?status=' . $j->status) ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Job board</a>
<div class="grid gap-6 lg:grid-cols-[1fr_21rem]">
    <article class="enter card overflow-hidden">
        <div class="h-2 <?= $j->status === 'pending' ? 'bg-gold-500' : ($j->status === 'approved' ? 'bg-emerald-600' : ($j->status === 'rejected' ? 'bg-[#b4483e]' : 'bg-[#8b95a5]')) ?>" aria-hidden="true"></div>
        <div class="p-6 sm:p-8">
            <div class="flex items-start gap-5">
                <span class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl font-serif text-3xl font-semibold shadow-[var(--shadow-card)] <?= $tile ?>"><?= esc(mb_strtoupper(mb_substr(trim((string) $j->company), 0, 1))) ?></span>
                <div class="min-w-0 flex-1">
                    <?= status_badge($j->status, $labels[$j->status] ?? null) ?>
                    <h2 class="page-title mt-2"><?= esc($j->title) ?></h2>
                    <p class="mt-1 text-lg font-medium text-[#4d5869]"><?= esc($j->company) ?></p>
                </div>
            </div>
            <div class="mt-5 flex flex-wrap gap-2 text-sm font-medium">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#eef1f5] px-3 py-1.5 text-[#4d5869]"><?= icon('map-pin') ?><?= esc($j->location) ?></span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-brand-700"><?= icon('clock-hour-4') ?><?= esc($types[$j->employment_type]) ?></span>
                <?php if ($j->industry): ?><span class="inline-flex items-center gap-1.5 rounded-full bg-[#eef1f5] px-3 py-1.5 text-[#4d5869]"><?= icon('building') ?><?= esc($j->industry) ?></span><?php endif ?>
                <?php foreach ($j->program_tags ? explode(',', $j->program_tags) : [] as $t): ?><span class="inline-flex items-center gap-1.5 rounded-full bg-gold-100 px-3 py-1.5 text-gold-800"><?= icon('school') ?><?= esc($t) ?></span><?php endforeach ?>
            </div>
            <h3 class="section-title mt-8 border-b-[1.5px] border-sand pb-2">Job description</h3>
            <div class="mt-4 text-[15px] leading-relaxed whitespace-pre-line text-[#3a4455]"><?= esc($j->description) ?></div>
            <dl class="mt-8 grid gap-3 sm:grid-cols-2">
                <?php foreach ([
                    ['link', 'Apply link', $j->apply_url ? '<span class="break-all">' . esc($j->apply_url) . '</span>' : '—'],
                    ['mail', 'Apply email', esc($j->apply_email ?? '—')],
                    ['calendar-off', 'Show until', esc($j->expires_at ? date('M j, Y', strtotime($j->expires_at)) : '—')],
                    ['user', 'Posted by', $j->poster_alumni_id ? '<a href="' . site_url('admin/alumni/' . $j->poster_alumni_id) . '" class="font-semibold text-brand-700 hover:underline">' . esc("{$j->first_name} {$j->last_name}") . '</a> · Batch ' . esc($j->batch_year) : 'Alumni Office'],
                ] as [$ic, $dt, $dd]): ?>
                    <div class="flex items-start gap-3 rounded-xl border-[1.5px] border-sand bg-[#f8fafc] p-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-brand-700 ring-1 ring-sand"><?= icon($ic) ?></span><div class="min-w-0 text-sm"><dt class="text-xs font-semibold tracking-wide text-[#6b7585] uppercase"><?= $dt ?></dt><dd class="mt-0.5 text-brand-900"><?= $dd ?></dd></div></div>
                <?php endforeach ?>
            </dl>
        </div>
    </article>
    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="bg-brand-800 px-5 py-4 text-white"><p class="text-xs font-semibold tracking-wider text-gold-300 uppercase">Moderator</p><p class="mt-0.5 font-serif text-lg font-semibold"><?= $j->status === 'pending' ? 'Review this post' : 'Post actions' ?></p></div>
            <div class="space-y-3 p-5">
                <?php if ($j->status === 'pending'): ?>
                    <ul class="space-y-2 text-sm text-[#3a4455]">
                        <?php foreach (['Real company and clear role', 'No fees asked from applicants', 'Apply link or email works'] as $c): ?>
                            <li class="flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 ring-1 ring-emerald-200"><?= icon('circle-check', 'text-emerald-600') ?><?= $c ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
                <?php if ($j->status !== 'approved'): ?>
                    <form method="post" action="<?= site_url("admin/jobs/{$j->id}/approve") ?>"><?= csrf_field() ?><button class="btn-success btn-lg w-full"><?= icon('circle-check') ?>Approve and publish</button></form>
                <?php endif ?>
                <?php if ($j->status === 'pending'): ?>
                    <form method="post" action="<?= site_url("admin/jobs/{$j->id}/reject") ?>" class="space-y-2 border-t-[1.5px] border-sand pt-3">
                        <?= csrf_field() ?>
                        <label for="reason" class="text-xs font-semibold text-[#566173]">Not suitable? Tell the poster why</label>
                        <textarea id="reason" name="reason" rows="2" maxlength="255" class="input text-sm" placeholder="Reason (emailed to the poster)"></textarea>
                        <button class="btn w-full border-[1.5px] border-[#e3a59e] bg-white text-[#8a2a24] hover:bg-[#f8e7e5]"><?= icon('circle-x') ?>Reject</button>
                    </form>
                <?php endif ?>
                <?php if ($j->status === 'approved'): ?>
                    <p class="flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200"><?= icon('broadcast') ?>Live on the alumni job board</p>
                    <form method="post" action="<?= site_url("admin/jobs/{$j->id}/close") ?>"><?= csrf_field() ?><button class="btn-secondary w-full" data-confirm="Take this post off the board?"><?= icon('lock') ?>Close post</button></form>
                <?php endif ?>
            </div>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
