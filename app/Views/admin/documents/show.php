<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
use App\Controllers\Admin\Documents as AdminDocs;
use App\Controllers\Alumni\Documents as Docs;

$labels = Docs::STATUS;
$steps  = ['pending', 'processing', 'ready', 'released'];
$next   = ['pending' => 'processing', 'processing' => 'ready', 'ready' => 'released'];
$at     = array_search($r->status, $steps, true);
$when   = [];
foreach ($history as $h) {
    $d = json_decode((string) $h->details, true) ?: [];
    if (! empty($d['status'])) {
        $when[$d['status']] = $h;
    }
}
?>
<a href="<?= site_url('admin/documents' . (in_array($r->status, ['released', 'declined'], true) ? '?status=' . $r->status : '')) ?>" class="btn-ghost btn-sm mb-4"><?= icon('arrow-left') ?>Document requests</a>

<div class="grid gap-6 lg:grid-cols-[1fr_21rem]">
    <div class="space-y-6">
        <section class="enter card overflow-hidden">
            <div class="flex flex-wrap items-center gap-4 bg-brand-800 px-6 py-5 text-white">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gold-500 text-brand-900"><?= icon(AdminDocs::ICONS[$r->document_type] ?? 'file', 'text-3xl') ?></span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold tracking-wider text-gold-300 uppercase">Request #<?= (int) $r->id ?> · <?= esc(date('M j, Y', strtotime($r->created_at))) ?></p>
                    <h2 class="mt-1 font-serif text-2xl leading-snug font-semibold"><?= esc(Docs::TYPES[$r->document_type][0]) ?></h2>
                </div>
                <span class="rounded-full px-3 py-1 text-sm font-semibold <?= $r->status === 'declined' ? 'bg-[#f8e7e5] text-[#8a2a24]' : ($r->status === 'released' ? 'bg-emerald-50 text-emerald-700' : 'bg-white/15 text-white') ?>"><?= esc($labels[$r->status]) ?></span>
            </div>

            <?php if ($r->status !== 'declined'): ?>
                <ol class="grid grid-cols-4 gap-2 border-b-[1.5px] border-sand px-6 py-5" aria-label="Progress">
                    <?php foreach ($steps as $k => $s): $done = $at !== false && $k <= $at; ?>
                        <li class="text-center">
                            <span class="mx-auto grid h-9 w-9 place-items-center rounded-full text-sm font-bold <?= $done ? 'bg-emerald-600 text-white' : 'bg-[#eef1f5] text-[#8b95a5] ring-1 ring-sand' ?>"><?= $done ? icon('check') : $k + 1 ?></span>
                            <span class="mt-2 block text-xs font-semibold <?= $done ? 'text-brand-900' : 'text-[#6b7585]' ?>"><?= esc($labels[$s]) ?></span>
                            <span class="block text-[11px] text-[#6b7585]"><?= $s === 'pending' ? esc(date('M j', strtotime($r->created_at))) : (isset($when[$s]) ? esc(date('M j', strtotime($when[$s]->created_at))) : '') ?></span>
                        </li>
                    <?php endforeach ?>
                </ol>
            <?php endif ?>

            <dl class="grid gap-3 p-6 sm:grid-cols-2">
                <?php foreach ([
                    ['copy', 'Copies', (int) $r->copies],
                    ['truck-delivery', 'Delivery', esc(Docs::DELIVERY[$r->delivery])],
                    ['target-arrow', 'Purpose', esc($r->purpose ?: '—')],
                    ['note', 'Staff note', esc($r->staff_note ?? '—')],
                ] as [$ic, $dt, $dd]): ?>
                    <div class="flex items-start gap-3 rounded-xl border-[1.5px] border-sand bg-[#f8fafc] p-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-brand-700 ring-1 ring-sand"><?= icon($ic) ?></span><div class="min-w-0 text-sm"><dt class="text-xs font-semibold tracking-wide text-[#6b7585] uppercase"><?= $dt ?></dt><dd class="mt-0.5 text-brand-900"><?= $dd ?></dd></div></div>
                <?php endforeach ?>
            </dl>
        </section>

        <section class="card p-6">
            <h3 class="section-title mb-4">History</h3>
            <ol class="space-y-3 border-l-2 border-sand pl-5">
                <li class="relative"><span class="absolute top-1 -left-[1.6rem] h-3 w-3 rounded-full bg-brand-700 ring-4 ring-white"></span><p class="text-sm font-semibold text-brand-900">Request received</p><p class="text-xs text-[#6b7585]"><?= esc(date('M j, Y g:i A', strtotime($r->created_at))) ?> · by the alumnus</p></li>
                <?php foreach ($history as $h): $d = json_decode((string) $h->details, true) ?: []; ?>
                    <li class="relative"><span class="absolute top-1 -left-[1.6rem] h-3 w-3 rounded-full <?= ($d['status'] ?? '') === 'declined' ? 'bg-[#b4483e]' : 'bg-emerald-600' ?> ring-4 ring-white"></span><p class="text-sm font-semibold text-brand-900">Marked <?= esc(strtolower($labels[$d['status'] ?? ''] ?? ($d['status'] ?? 'updated'))) ?></p><p class="text-xs text-[#6b7585]"><?= esc(date('M j, Y g:i A', strtotime($h->created_at))) ?> · by <?= esc($h->username ?? 'staff') ?></p></li>
                <?php endforeach ?>
            </ol>
        </section>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card p-5">
            <p class="text-xs font-semibold tracking-wider text-[#6b7585] uppercase">Requested by</p>
            <a href="<?= site_url('admin/alumni/' . $r->alumni_id) ?>" class="mt-3 flex items-center gap-3 rounded-xl p-2 transition hover:bg-[#f3f5f8]"><?= initials_avatar($r->first_name, $r->last_name, 'h-12 w-12 text-base') ?><span class="min-w-0"><span class="block font-semibold text-brand-900"><?= esc("{$r->first_name} {$r->last_name}") ?></span><span class="block text-xs text-[#6b7585]"><?= esc($r->student_no) ?> · <?= esc($r->program) ?> <?= esc($r->batch_year) ?></span></span></a>
            <ul class="mt-3 space-y-1.5 text-sm text-[#3a4455]">
                <?php if ($r->email): ?><li class="flex items-center gap-2"><?= icon('mail', 'text-[#8b95a5]') ?><span class="truncate"><?= esc($r->email) ?></span></li><?php endif ?>
                <?php if ($r->contact_no): ?><li class="flex items-center gap-2"><?= icon('phone', 'text-[#8b95a5]') ?><?= esc($r->contact_no) ?></li><?php endif ?>
                <?php if ($r->city): ?><li class="flex items-center gap-2"><?= icon('map-pin', 'text-[#8b95a5]') ?><?= esc($r->city) ?></li><?php endif ?>
            </ul>
        </div>
        <?php if (isset($next[$r->status])): ?>
            <form method="post" action="<?= site_url("admin/documents/{$r->id}/status") ?>" class="card overflow-hidden">
                <?= csrf_field() ?>
                <div class="bg-brand-800 px-5 py-4 text-white"><p class="text-xs font-semibold tracking-wider text-gold-300 uppercase">Next step</p><p class="mt-0.5 font-serif text-lg font-semibold">Mark <?= esc(strtolower($labels[$next[$r->status]])) ?></p></div>
                <div class="space-y-3 p-5">
                    <label for="note" class="text-xs font-semibold text-[#566173]">Note to the alumnus (optional; required when declining)</label>
                    <textarea id="note" name="note" rows="2" maxlength="255" class="input text-sm" placeholder="e.g. Ready for pickup on Monday"></textarea>
                    <button name="status" value="<?= $next[$r->status] ?>" class="btn-primary w-full"><?= icon('arrow-right') ?>Mark <?= esc(strtolower($labels[$next[$r->status]])) ?></button>
                    <?php if ($r->status === 'pending'): ?><button name="status" value="declined" class="btn w-full border-[1.5px] border-[#e3a59e] bg-white text-[#8a2a24] hover:bg-[#f8e7e5]"><?= icon('circle-x') ?>Decline</button><?php endif ?>
                    <p class="text-xs text-[#6b7585]">The alumnus gets a notification each time.</p>
                </div>
            </form>
        <?php endif ?>
    </aside>
</div>
<?= $this->endSection() ?>
