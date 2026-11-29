<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?php $types = \App\Controllers\Alumni\Jobs::TYPES; ?>
<?= view('partials/page_hero', ['img' => 'careers', 'eyebrow' => 'Career opportunities', 'heading' => 'Opportunities from the Northbridge network', 'text' => 'Openings shared by alumni and partner employers, reviewed by the Alumni Office.']) ?>
<section class="mx-auto max-w-6xl px-4 py-14">
    <form method="get" class="mb-8 flex gap-2">
        <div class="relative flex-1"><?= icon('search', 'pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#6b7585]') ?><input type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Job title, company or city" class="input !pl-10" aria-label="Search jobs"></div>
        <button class="btn-primary">Search</button>
    </form>
    <?php if (! $rows): ?><?= empty_state('briefcase-off', 'No openings match', 'Try another search, or check back soon.') ?><?php endif ?>
    <div class="divide-y-[1.5px] divide-sand overflow-hidden rounded-xl border-[1.5px] border-sand bg-white">
        <?php foreach ($rows as $j): ?>
            <a href="<?= site_url('careers/' . $j->id) ?>" class="group flex flex-wrap items-center gap-4 p-5 transition hover:bg-brand-50">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-lg bg-brand-800 font-serif text-lg font-semibold text-gold-300"><?= esc(mb_strtoupper(mb_substr($j->company, 0, 1))) ?></span>
                <div class="min-w-0 flex-1"><p class="font-semibold text-brand-900 group-hover:underline"><?= esc($j->title) ?></p><p class="text-sm text-[#566173]"><?= esc($j->company) ?> · <?= esc($j->location) ?></p></div>
                <span class="badge-gray"><?= esc($types[$j->employment_type]) ?></span>
                <span class="text-xs text-[#6b7585]"><?= esc(time_ago($j->created_at)) ?></span>
            </a>
        <?php endforeach ?>
    </div>
    <p class="mt-6 text-sm text-[#566173]">Alumni can post openings from their company in the <a href="<?= site_url('alumni/jobs/new') ?>" class="font-medium text-brand-700 underline">alumni portal</a>.</p>
</section>
<?= $this->endSection() ?>
