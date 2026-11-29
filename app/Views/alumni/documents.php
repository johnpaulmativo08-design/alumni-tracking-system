<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$types = \App\Controllers\Alumni\Documents::TYPES;
$status = \App\Controllers\Alumni\Documents::STATUS;
$steps = ['pending', 'processing', 'ready', 'released'];
?>
<h1 class="page-title">Document requests</h1>
<p class="muted mt-1">Certificates and certified copies from the Alumni Office and the Registrar.</p>

<div class="mt-6 grid gap-8 lg:grid-cols-[1fr_24rem]">
    <section>
        <h2 class="section-title mb-4">My requests</h2>
        <?php if (! $rows): ?>
            <?= empty_state('file-certificate', 'No requests yet', 'Use the form to request your first document.') ?>
        <?php endif ?>
        <div class="space-y-4">
            <?php foreach ($rows as $r): ?>
                <?php $idx = array_search($r->status, $steps, true); ?>
                <article class="rounded-xl border-[1.5px] border-sand bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div><p class="font-semibold text-brand-900"><?= esc($types[$r->document_type][0]) ?></p><p class="text-sm text-[#566173]"><?= (int) $r->copies ?> cop<?= $r->copies > 1 ? 'ies' : 'y' ?> · <?= esc(\App\Controllers\Alumni\Documents::DELIVERY[$r->delivery]) ?> · requested <?= esc(date('M j, Y', strtotime($r->created_at))) ?></p></div>
                        <?= status_badge($r->status === 'declined' ? 'rejected' : ($r->status === 'released' ? 'approved' : ($r->status === 'ready' ? 'open' : 'pending')), $status[$r->status]) ?>
                    </div>
                    <?php if ($r->status !== 'declined'): ?>
                        <ol class="mt-4 grid grid-cols-4 gap-2" aria-label="Progress">
                            <?php foreach ($steps as $i => $s): ?>
                                <li class="text-center"><span class="block h-1.5 rounded-full <?= $idx !== false && $i <= $idx ? 'bg-brand-500' : 'bg-cream-100' ?>"></span><span class="mt-1.5 block text-[11px] <?= $idx !== false && $i <= $idx ? 'font-semibold text-brand-900' : 'text-[#6b7585]' ?>"><?= esc($status[$s]) ?></span></li>
                            <?php endforeach ?>
                        </ol>
                    <?php endif ?>
                    <?php if ($r->staff_note): ?><p class="mt-3 rounded-lg bg-cream-100/70 px-3 py-2 text-sm text-[#3a4455]"><?= icon('message') ?> <?= esc($r->staff_note) ?></p><?php endif ?>
                    <?php if ($r->status === 'pending'): ?>
                        <form method="post" action="<?= site_url("alumni/documents/{$r->id}/cancel") ?>" class="mt-3 text-right"><?= csrf_field() ?><button class="btn-ghost btn-sm" data-confirm="Cancel this request?">Cancel request</button></form>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    </section>
    <aside>
        <form method="post" action="<?= site_url('alumni/documents') ?>" class="card-pad space-y-4 lg:sticky lg:top-24">
            <?= csrf_field() ?>
            <h2 class="section-title">New request</h2>
            <fieldset class="space-y-2">
                <legend class="label">Document</legend>
                <?php foreach ($types as $k => [$label, $hint]): ?>
                    <label class="flex cursor-pointer gap-3 rounded-lg border-[1.5px] border-sand p-3 text-sm transition has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50">
                        <input type="radio" name="document_type" value="<?= $k ?>" required <?= old('document_type') === $k ? 'checked' : '' ?> class="mt-0.5 accent-brand-800">
                        <span><span class="block font-medium text-brand-900"><?= esc($label) ?></span><span class="text-xs text-[#566173]"><?= esc($hint) ?></span></span>
                    </label>
                <?php endforeach ?>
            </fieldset>
            <?= ui_input('purpose', 'Purpose', null, ['required' => true, 'placeholder' => 'e.g. Employment requirement']) ?>
            <div class="grid grid-cols-[6rem_1fr] gap-3">
                <?= ui_input('copies', 'Copies', 1, ['type' => 'number', 'min' => 1, 'max' => 5, 'required' => true]) ?>
                <?= ui_select('delivery', 'Delivery', \App\Controllers\Alumni\Documents::DELIVERY, 'pickup', true, null) ?>
            </div>
            <?php if ($profile->verification_status === 'verified'): ?>
                <button class="btn-primary w-full"><?= icon('send') ?>Submit request</button>
            <?php else: ?>
                <p class="panel text-sm"><?= icon('lock') ?> Requests open once your account is verified.</p>
            <?php endif ?>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
