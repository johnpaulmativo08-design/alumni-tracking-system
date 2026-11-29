<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<p class="muted mb-6 flex items-center gap-1.5"><?= icon('building') ?><?= esc($scope) ?></p>
<div class="grid gap-6 lg:grid-cols-2">
    <a href="<?= site_url('admin/reports/employment') ?>" class="card group flex flex-col p-6 hover:border-brand-200">
        <span class="grid h-12 w-12 place-items-center rounded-xl bg-brand-800 text-gold-300"><?= icon('chart-bar', 'text-2xl') ?></span>
        <h3 class="mt-4 font-serif text-2xl font-semibold text-brand-900 group-hover:underline">Employment rate per program</h3>
        <p class="mt-1 text-sm text-stone-600">Current status of verified alumni by program or batch: employed, self-employed, unemployed, studying — with course relevance, abroad share and time to first job.</p>
        <div class="mt-6 grid grid-cols-3 gap-3 border-t-[1.5px] border-sand pt-4">
            <div><p class="text-xs text-stone-500">Employment rate</p><p class="font-serif text-2xl font-semibold text-brand-900"><?= $emp['rate'] ?? '—' ?>%</p></div>
            <div><p class="text-xs text-stone-500">Course-related</p><p class="font-serif text-2xl font-semibold text-brand-900"><?= $emp['related_pct'] ?? '—' ?>%</p></div>
            <div><p class="text-xs text-stone-500">Traced</p><p class="font-serif text-2xl font-semibold text-brand-900"><?= number_format($emp['traced']) ?></p></div>
        </div>
    </a>
    <a href="<?= site_url('admin/reports/ched') ?>" class="card group flex flex-col p-6 hover:border-brand-200">
        <span class="grid h-12 w-12 place-items-center rounded-xl bg-brand-500 text-brand-900"><?= icon('certificate', 'text-2xl') ?></span>
        <h3 class="mt-4 font-serif text-2xl font-semibold text-brand-900 group-hover:underline">CHED graduate employability</h3>
        <p class="mt-1 text-sm text-stone-600">Results of the Graduate Tracer Study in CHED format: employability per program, first-job timing, how jobs were found, starting pay and curriculum relevance.</p>
        <div class="mt-6 grid grid-cols-3 gap-3 border-t-[1.5px] border-sand pt-4">
            <?php if ($latest && $latest['survey']): $yes = $latest['employed_now']['options'][0] ?? null; ?>
                <div><p class="text-xs text-stone-500">Latest study</p><p class="truncate text-sm font-medium"><?= esc($latest['survey']->title) ?></p></div>
                <div><p class="text-xs text-stone-500">Respondents</p><p class="font-serif text-2xl font-semibold text-brand-900"><?= number_format($latest['total']) ?></p></div>
                <div><p class="text-xs text-stone-500">Presently employed</p><p class="font-serif text-2xl font-semibold text-brand-900"><?= $yes['pct'] ?? '—' ?>%</p></div>
            <?php else: ?>
                <p class="col-span-3 text-sm text-stone-500">No CHED tracer survey yet.</p>
            <?php endif ?>
        </div>
    </a>
</div>
<?= $this->endSection() ?>
