<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'graduation', 'eyebrow' => 'Alumni directory', 'heading' => 'Find a fellow Northbridger', 'text' => 'Only alumni who chose to be listed publicly appear here. Members can see more in the alumni portal.']) ?>
<section class="mx-auto max-w-6xl px-4 py-14">
    <form method="get" class="mb-8 flex flex-wrap gap-2">
        <div class="relative min-w-60 flex-1"><?= icon('search', 'pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#6b7585]') ?><input type="search" name="q" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Name or headline" class="input !pl-10" aria-label="Search"></div>
        <select name="program" class="input w-auto" aria-label="Program"><option value="">All programs</option><?php foreach ($programs as $id => $c): ?><option value="<?= $id ?>" <?= $filters['program'] === (int) $id ? 'selected' : '' ?>><?= esc($c) ?></option><?php endforeach ?></select>
        <select name="batch" class="input w-auto" aria-label="Batch"><option value="">All batches</option><?php foreach (range((int) date('Y'), 2018) as $y): ?><option value="<?= $y ?>" <?= $filters['batch'] === $y ? 'selected' : '' ?>><?= $y ?></option><?php endforeach ?></select>
        <button class="btn-primary">Search</button>
    </form>
    <?php if (! $rows): ?>
        <?= empty_state('address-book', 'No public profiles match', 'Many alumni keep their profile visible to members only. Join the network to search the full directory.', '<a href="' . site_url('register') . '" class="btn-primary">Join the network</a>') ?>
    <?php else: ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($rows as $r): ?>
                <div class="flex items-center gap-4 rounded-xl border-[1.5px] border-sand bg-white p-4">
                    <?= initials_avatar($r->first_name, $r->last_name, 'h-12 w-12 text-sm') ?>
                    <div class="min-w-0"><p class="font-semibold text-brand-900"><?= esc("{$r->first_name} {$r->last_name}") ?></p><p class="text-xs text-gold-700"><?= esc($r->program) ?> · Batch <?= esc($r->batch_year) ?></p><?php if ($r->headline): ?><p class="truncate text-sm text-[#566173]"><?= esc($r->headline) ?></p><?php endif ?></div>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
