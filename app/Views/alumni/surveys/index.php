<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<div class="mb-6">
    <p class="eyebrow">Graduate tracer study</p>
    <h2 class="page-title mt-1">Surveys</h2>
    <p class="muted mt-1">Your answers shape how Northbridge improves its programs. They're reported only in totals.</p>
</div>

<?php if (! $verified): ?>
    <?= empty_state('lock', 'Surveys open after verification', 'Once the Alumni Office verifies your account, surveys for your batch will appear here.') ?>
<?php else: ?>
    <h3 class="section-title mb-3">Waiting for you</h3>
    <?php if (! $open): ?>
        <?= empty_state('clipboard-check', 'You\'re all caught up', 'There are no open surveys for your batch right now.') ?>
    <?php else: ?>
        <div class="grid gap-4 md:grid-cols-2">
            <?php foreach ($open as $s): ?>
                <article class="card-pad relative overflow-hidden">
                    <div class="absolute top-0 right-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-brand-50"></div>
                    <div class="relative">
                        <?php if ($s->is_ched_tracer): ?><span class="badge-gold"><?= icon('certificate') ?>CHED tracer study</span><?php endif ?>
                        <h4 class="mt-2 font-serif text-xl font-semibold text-brand-900"><?= esc($s->title) ?></h4>
                        <p class="mt-1 line-clamp-2 text-sm text-stone-600"><?= esc($s->description) ?></p>
                        <p class="mt-3 flex items-center gap-1.5 text-xs text-stone-500"><?= icon('clock') ?>About 5 minutes<?= $s->closes_at ? ' · closes ' . esc(date('M j', strtotime($s->closes_at))) : '' ?></p>
                        <a href="<?= site_url('alumni/surveys/' . $s->id) ?>" class="btn-primary mt-4">Start survey <?= icon('arrow-right') ?></a>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
<?php endif ?>

<?php if ($answered): ?>
    <h3 class="section-title mt-8 mb-3">Answered</h3>
    <ul class="card divide-y-[1.5px] divide-sand">
        <?php foreach ($answered as $a): ?>
            <li><a href="<?= site_url('alumni/surveys/' . $a->id) ?>" class="flex items-center gap-3 px-4 py-3 hover:bg-cream/60">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-emerald-50 text-emerald-700"><?= icon('check') ?></span>
                <span class="flex-1"><span class="block text-sm font-medium"><?= esc($a->title) ?></span><span class="block text-xs text-stone-500">Submitted <?= esc(date('M j, Y', strtotime($a->submitted_at))) ?></span></span>
                <span class="text-sm text-brand-700">View answers</span>
            </a></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
<?= $this->endSection() ?>
