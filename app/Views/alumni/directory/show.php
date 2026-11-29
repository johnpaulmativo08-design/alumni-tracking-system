<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<a href="<?= esc(previous_url() && str_contains(previous_url(), '/alumni/directory') ? previous_url() : site_url('alumni/directory'), 'attr') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Directory</a>
<div class="mx-auto grid max-w-4xl gap-6 md:grid-cols-[18rem_1fr]">
    <aside class="card-pad text-center">
        <div class="flex justify-center"><?= initials_avatar($a->first_name, $a->last_name, 'h-24 w-24 text-2xl', $a->photo_path ? site_url('media/photo/' . $a->id) : null) ?></div>
        <h2 class="mt-3 font-serif text-2xl font-semibold text-brand-900"><?= esc("{$a->first_name} {$a->last_name}") ?></h2>
        <p class="text-sm text-stone-600"><?= esc($a->program_name) ?></p>
        <p class="mt-1"><span class="badge-gold"><?= icon('school') ?>Batch <?= esc($a->batch_year) ?></span></p>
        <?php if ($a->city): ?><p class="mt-3 text-sm text-stone-500"><?= icon('map-pin') ?> <?= esc($a->city) ?><?= $a->province ? ', ' . esc($a->province) : '' ?></p><?php endif ?>
        <?php if ($a->privacy_show_contact): ?>
            <div class="mt-4 space-y-2 border-t-[1.5px] border-sand pt-4 text-left text-sm">
                <?php if ($a->email): ?><a href="mailto:<?= esc($a->email, 'attr') ?>" class="flex items-center gap-2 text-brand-700 hover:underline"><?= icon('mail') ?><span class="truncate"><?= esc($a->email) ?></span></a><?php endif ?>
                <?php if ($a->contact_no): ?><p class="flex items-center gap-2"><?= icon('phone') ?><?= esc($a->contact_no) ?></p><?php endif ?>
            </div>
        <?php else: ?>
            <p class="mt-4 border-t-[1.5px] border-sand pt-4 text-xs text-stone-400"><?= icon('lock') ?> Contact details are private.</p>
        <?php endif ?>
    </aside>
    <section class="space-y-4">
        <div class="card-pad">
            <h3 class="section-title mb-3">Career</h3>
            <?php if (! $jobs): ?><p class="muted">No work history shared.</p><?php endif ?>
            <ol class="space-y-4">
                <?php foreach ($jobs as $j): ?>
                    <li class="flex gap-3">
                        <span class="mt-1 grid h-9 w-9 shrink-0 place-items-center rounded-lg <?= $j->is_current ? 'bg-brand-800 text-gold-300' : 'bg-cream-100 text-stone-500' ?>"><?= icon('briefcase') ?></span>
                        <div><p class="font-medium"><?= esc($j->position) ?></p><p class="text-sm text-stone-600"><?= esc($j->employer_name) ?><?= $j->industry ? ' · ' . esc($j->industry) : '' ?></p><p class="text-xs text-stone-400"><?= esc(date('Y', strtotime($j->start_date))) ?> – <?= $j->is_current ? 'present' : esc(date('Y', strtotime($j->end_date ?? $j->start_date))) ?><?= $j->location_type === 'abroad' ? ' · ' . esc($j->country) : '' ?></p></div>
                    </li>
                <?php endforeach ?>
            </ol>
        </div>
        <?php if ($eligs): ?>
            <div class="card-pad"><h3 class="section-title mb-3">Licenses</h3><div class="flex flex-wrap gap-2"><?php foreach ($eligs as $e): ?><span class="badge-navy"><?= icon('certificate') ?><?= esc($e->name) ?></span><?php endforeach ?></div></div>
        <?php endif ?>
    </section>
</div>
<?= $this->endSection() ?>
