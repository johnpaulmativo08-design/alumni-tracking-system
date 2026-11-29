<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<div class="mb-6"><p class="eyebrow">Data Privacy Act of 2012 (RA 10173)</p><h2 class="page-title mt-1">My data and privacy</h2></div>
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <section class="card-pad">
            <div class="flex items-start gap-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-800 text-gold-300"><?= icon('download', 'text-xl') ?></span>
                <div class="flex-1">
                    <h3 class="section-title">Download my data</h3>
                    <p class="mt-1 text-sm text-stone-600">Everything we hold about you — profile, career, survey answers, RSVPs, job posts, consents — as a JSON file.</p>
                    <a href="<?= site_url('alumni/privacy/download') ?>" class="btn-primary mt-4"><?= icon('file-download') ?>Download (.json)</a>
                </div>
            </div>
        </section>
        <section class="card-pad">
            <h3 class="section-title">Ask us to correct or delete your data</h3>
            <p class="mt-1 text-sm text-stone-600">You can fix contact details and career records yourself in <a href="<?= site_url('alumni/profile') ?>" class="text-brand-700 underline">My profile</a> and <a href="<?= site_url('alumni/career') ?>" class="text-brand-700 underline">Career</a>. For records from the Registrar (name, birthdate, program), or to close your account, send a request.</p>
            <form method="post" action="<?= site_url('alumni/privacy/request') ?>" class="mt-4 space-y-3">
                <?= csrf_field() ?>
                <div class="grid gap-2 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border-[1.5px] border-sand p-3 text-sm has-[:checked]:border-brand-700 has-[:checked]:bg-brand-50"><input type="radio" name="type" value="correction" checked class="mt-0.5 accent-brand-800"><span><span class="font-medium">Correct my records</span><span class="block text-xs text-stone-500">e.g. misspelled name, wrong birthdate</span></span></label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border-[1.5px] border-sand p-3 text-sm has-[:checked]:border-red-400 has-[:checked]:bg-red-50"><input type="radio" name="type" value="deletion" class="mt-0.5 accent-red-700"><span><span class="font-medium">Delete my account</span><span class="block text-xs text-stone-500">Removes your profile; survey totals stay anonymous</span></span></label>
                </div>
                <textarea name="details" rows="3" maxlength="2000" class="input" placeholder="Details (what should be corrected, or why you're leaving — optional for deletion)"><?= esc(old('details') ?? '') ?></textarea>
                <button class="btn-secondary"><?= icon('send') ?>Send request</button>
            </form>
            <?php if ($requests): ?>
                <ul class="mt-5 divide-y-[1.5px] divide-sand border-t-[1.5px] border-sand">
                    <?php foreach ($requests as $r): ?>
                        <li class="flex flex-wrap items-center gap-3 py-3 text-sm">
                            <span class="font-medium"><?= $r->type === 'deletion' ? 'Account deletion' : 'Correction' ?></span>
                            <span class="text-stone-500"><?= esc(date('M j, Y', strtotime($r->created_at))) ?></span>
                            <span class="ml-auto"><?= status_badge($r->status === 'completed' ? 'approved' : ($r->status === 'declined' ? 'rejected' : 'pending'), ucfirst($r->status)) ?></span>
                            <?php if ($r->note): ?><p class="w-full text-xs text-stone-500">Office note: <?= esc($r->note) ?></p><?php endif ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </section>
    </div>
    <aside class="space-y-6">
        <section class="card-pad">
            <h3 class="section-title mb-3">Your consents</h3>
            <?php if (! $consents): ?><p class="muted">No consent recorded.</p><?php endif ?>
            <ul class="space-y-2 text-sm">
                <?php foreach ($consents as $c): ?><li class="flex items-center gap-2"><?= icon('circle-check', 'text-emerald-600') ?>Privacy notice v<?= esc($c->version) ?> · <?= esc(date('M j, Y', strtotime($c->accepted_at))) ?></li><?php endforeach ?>
            </ul>
            <a href="<?= site_url('privacy') ?>" target="_blank" class="mt-3 inline-block text-sm text-brand-700 underline">Read the privacy notice</a>
        </section>
        <?php if ($profile): ?>
            <section class="card-pad text-sm">
                <h3 class="section-title mb-3">Directory visibility</h3>
                <p><?= $profile->privacy_show_in_directory ? icon('eye', 'text-emerald-600') . ' Listed in the alumni directory' : icon('eye-off', 'text-stone-500') . ' Hidden from the directory' ?></p>
                <p class="mt-1"><?= $profile->privacy_show_contact ? icon('phone', 'text-emerald-600') . ' Contact details shown' : icon('lock', 'text-stone-500') . ' Contact details private' ?></p>
                <a href="<?= site_url('alumni/profile') ?>" class="btn-ghost btn-sm mt-3"><?= icon('settings') ?>Change</a>
            </section>
        <?php endif ?>
    </aside>
</div>
<?= $this->endSection() ?>
