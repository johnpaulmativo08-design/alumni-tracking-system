<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/jobs?status=' . $j->status) ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Job board</a>
<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <article class="card-pad sm:p-8">
        <?= status_badge($j->status) ?>
        <h2 class="page-title mt-3"><?= esc($j->title) ?></h2>
        <p class="text-stone-600"><?= esc($j->company) ?> · <?= esc($j->location) ?> · <?= esc($types[$j->employment_type]) ?><?= $j->industry ? ' · ' . esc($j->industry) : '' ?></p>
        <?php if ($j->program_tags): ?><p class="mt-2 flex flex-wrap gap-1"><?php foreach (explode(',', $j->program_tags) as $t): ?><span class="badge-gold"><?= esc($t) ?></span><?php endforeach ?></p><?php endif ?>
        <div class="mt-6 leading-relaxed whitespace-pre-line text-stone-700"><?= esc($j->description) ?></div>
        <dl class="mt-6 grid gap-2 rounded-xl bg-cream p-4 text-sm sm:grid-cols-2">
            <div><dt class="text-stone-500">Apply link</dt><dd class="break-all"><?= esc($j->apply_url ?? '—') ?></dd></div>
            <div><dt class="text-stone-500">Apply email</dt><dd><?= esc($j->apply_email ?? '—') ?></dd></div>
            <div><dt class="text-stone-500">Show until</dt><dd><?= esc($j->expires_at ?? '—') ?></dd></div>
            <div><dt class="text-stone-500">Posted by</dt><dd><?php if ($j->poster_alumni_id): ?><a href="<?= site_url('admin/alumni/' . $j->poster_alumni_id) ?>" class="text-brand-700 hover:underline"><?= esc("{$j->first_name} {$j->last_name}") ?></a> (Batch <?= esc($j->batch_year) ?>)<?php else: ?>Alumni Office<?php endif ?></dd></div>
        </dl>
    </article>
    <aside class="card-pad space-y-3 lg:sticky lg:top-24 lg:self-start">
        <p class="text-sm font-medium">Review checklist</p>
        <ul class="space-y-1 text-sm text-stone-600">
            <li><?= icon('check', 'text-emerald-600') ?> Real company and clear role</li>
            <li><?= icon('check', 'text-emerald-600') ?> No fees asked from applicants</li>
            <li><?= icon('check', 'text-emerald-600') ?> Apply link or email works</li>
        </ul>
        <?php if ($j->status !== 'approved'): ?>
            <form method="post" action="<?= site_url("admin/jobs/{$j->id}/approve") ?>"><?= csrf_field() ?><button class="btn-success w-full"><?= icon('circle-check') ?>Approve and publish</button></form>
        <?php endif ?>
        <?php if ($j->status === 'pending'): ?>
            <form method="post" action="<?= site_url("admin/jobs/{$j->id}/reject") ?>" class="space-y-2">
                <?= csrf_field() ?>
                <textarea name="reason" rows="2" maxlength="255" class="input text-sm" placeholder="Reason (emailed to the poster)"></textarea>
                <button class="btn w-full border-[1.5px] border-red-200 bg-white text-red-700 hover:bg-red-50"><?= icon('circle-x') ?>Reject</button>
            </form>
        <?php endif ?>
        <?php if ($j->status === 'approved'): ?>
            <form method="post" action="<?= site_url("admin/jobs/{$j->id}/close") ?>"><?= csrf_field() ?><button class="btn-secondary w-full" data-confirm="Take this post off the board?"><?= icon('lock') ?>Close post</button></form>
        <?php endif ?>
    </aside>
</div>
<?= $this->endSection() ?>
