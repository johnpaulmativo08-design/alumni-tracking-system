<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$opts = ['going' => ['Going', 'circle-check', 'btn-success'], 'maybe' => ['Maybe', 'help', 'btn-gold'], 'not_going' => ['Can\'t go', 'x', 'btn-secondary']];
$cur  = $mine->status ?? null;
$past = $e->starts_at < date('Y-m-d H:i:s');
?>
<a href="<?= site_url('alumni/events') ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Events</a>
<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <article class="card overflow-hidden">
        <div class="relative bg-brand-800 p-6 text-white sm:p-8">
            <div class="absolute -top-10 -right-10 h-40 w-40 rounded-full bg-brand-500/20"></div>
            <div class="relative flex items-start gap-4">
                <?= view('partials/date_tile', ['date' => $e->starts_at, 'dark' => false]) ?>
                <div>
                    <?php if ($e->status === 'cancelled'): ?><?= status_badge('cancelled') ?><?php elseif ($past): ?><span class="badge-gray">Past event</span><?php endif ?>
                    <h2 class="mt-1 font-serif text-3xl font-semibold"><?= esc($e->title) ?></h2>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="flex gap-3"><?= icon('clock', 'mt-0.5 text-xl text-gold-600') ?><div><dt class="text-xs text-stone-500">When</dt><dd class="font-medium"><?= esc(date('l, F j, Y', strtotime($e->starts_at))) ?><br><?= esc(date('g:i A', strtotime($e->starts_at))) ?><?= $e->ends_at ? ' – ' . esc(date('g:i A', strtotime($e->ends_at))) : '' ?></dd></div></div>
                <div class="flex gap-3"><?= icon('map-pin', 'mt-0.5 text-xl text-gold-600') ?><div><dt class="text-xs text-stone-500">Where</dt><dd class="font-medium"><?= esc($e->venue) ?></dd></div></div>
            </dl>
            <div class="mt-6 leading-relaxed whitespace-pre-line text-stone-700"><?= esc($e->description) ?></div>
        </div>
    </article>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card-pad">
            <p class="text-sm text-stone-500"><span class="font-serif text-3xl font-semibold text-brand-900"><?= (int) $going ?></span> going<?= $e->capacity ? ' · ' . max(0, $e->capacity - $going) . ' of ' . (int) $e->capacity . ' seats left' : '' ?></p>
            <?php if ($canRsvp): ?>
                <p class="mt-4 mb-2 text-sm font-medium">Are you coming?</p>
                <form method="post" action="<?= site_url("alumni/events/{$e->id}/rsvp") ?>" class="grid gap-2">
                    <?= csrf_field() ?>
                    <?php foreach ($opts as $v => [$label, $ic, $cls]): ?>
                        <?php $disabled = $v === 'going' && $full && $cur !== 'going'; ?>
                        <button name="status" value="<?= $v ?>" <?= $disabled ? 'disabled title="Event is full"' : '' ?> class="<?= $cur === $v ? $cls : 'btn-secondary' ?> w-full justify-start">
                            <?= icon($ic) ?><?= esc($label) ?><?= $cur === $v ? ' <span class="ml-auto text-xs opacity-80">your answer</span>' : '' ?>
                        </button>
                    <?php endforeach ?>
                </form>
                <?php if ($full && $cur !== 'going'): ?><p class="mt-2 text-xs text-red-700">This event is full.</p><?php endif ?>
            <?php elseif ($profile->verification_status !== 'verified'): ?>
                <p class="mt-3 text-sm text-stone-500">RSVP opens once your account is verified.</p>
            <?php elseif ($cur): ?>
                <p class="mt-3"><?= status_badge($cur, $opts[$cur][0]) ?></p>
            <?php endif ?>
        </div>
        <?php if ($batchmates): ?>
            <div class="card-pad">
                <p class="mb-3 text-sm font-medium">Batchmates going</p>
                <div class="flex -space-x-2">
                    <?php foreach ($batchmates as $b): ?><span title="<?= esc("{$b->first_name} {$b->last_name}", 'attr') ?>"><?= initials_avatar($b->first_name, $b->last_name, 'h-9 w-9 text-xs', $b->photo_path ? site_url('media/photo/' . $b->id) : null) ?></span><?php endforeach ?>
                </div>
            </div>
        <?php endif ?>
    </aside>
</div>
<?= $this->endSection() ?>
