<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$badge = ['verified' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-700', 'rejected' => 'bg-red-50 text-red-700'];
$cmp   = $grad ? [
    'Name'       => ["{$a->first_name} {$a->middle_name} {$a->last_name}", "{$grad->first_name} {$grad->middle_name} {$grad->last_name}"],
    'Birthdate'  => [$a->birthdate, $grad->birthdate],
    'Program'    => [$a->program_id, $grad->program_id],
    'Batch'      => [(string) $a->batch_year, (string) $grad->year_graduated],
] : [];
$allMatch = $grad && ! array_filter($cmp, static fn ($p) => (string) $p[0] !== (string) $p[1]);
$return   = previous_url() && str_contains(previous_url(), '/admin/alumni?') ? parse_url(previous_url(), PHP_URL_PATH) . '?' . parse_url(previous_url(), PHP_URL_QUERY) : '/admin/alumni?status=pending';
?>
<a href="<?= esc(site_url(ltrim($return, '/')), 'attr') ?>" class="text-sm text-brand-700 hover:underline">← Back to list</a>

<div class="mt-3 mb-6 flex flex-wrap items-start justify-between gap-4">
    <div class="flex items-center gap-4">
        <?php if ($a->photo_path): ?>
            <img src="<?= site_url('media/photo/' . $a->id) ?>" alt="" class="h-16 w-16 rounded-full object-cover">
        <?php else: ?>
            <div class="grid h-16 w-16 place-items-center rounded-full bg-brand-100 text-xl font-semibold text-brand-700"><?= esc(mb_substr($a->first_name, 0, 1) . mb_substr($a->last_name, 0, 1)) ?></div>
        <?php endif ?>
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900"><?= esc("{$a->first_name} {$a->last_name}") ?></h2>
            <p class="text-sm text-slate-500"><?= esc($a->program_code) ?> · Batch <?= esc($a->batch_year) ?> · <?= esc($a->student_no) ?></p>
        </div>
        <span class="rounded-full px-2.5 py-1 text-xs font-medium <?= $badge[$a->verification_status] ?>"><?= esc(ucfirst($a->verification_status)) ?></span>
    </div>

    <?php if ($canVerify && $a->verification_status !== 'verified'): ?>
        <div class="flex flex-wrap items-start gap-2">
            <form method="post" action="<?= site_url("admin/alumni/{$a->id}/approve") ?>">
                <?= csrf_field() ?><input type="hidden" name="return" value="<?= esc($return, 'attr') ?>">
                <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Approve</button>
            </form>
            <?php if ($a->verification_status === 'pending'): ?>
                <details class="relative">
                    <summary class="cursor-pointer list-none rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Reject…</summary>
                    <form method="post" action="<?= site_url("admin/alumni/{$a->id}/reject") ?>" class="absolute right-0 z-10 mt-2 w-80 space-y-2 rounded-xl border border-slate-200 bg-white p-4 shadow-lg">
                        <?= csrf_field() ?><input type="hidden" name="return" value="<?= esc($return, 'attr') ?>">
                        <label for="reason" class="block text-sm font-medium">Reason (shown to the alumnus)</label>
                        <textarea id="reason" name="reason" rows="3" required minlength="5" maxlength="255" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">Details do not match the Registrar's records.</textarea>
                        <button class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Reject account</button>
                    </form>
                </details>
            <?php endif ?>
        </div>
    <?php endif ?>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="font-semibold">Registrar match</h3>
                <?php if (! $grad): ?>
                    <span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">No graduate record linked</span>
                <?php elseif ($allMatch): ?>
                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">✓ Matches the Registrar's record</span>
                <?php else: ?>
                    <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">Differences found</span>
                <?php endif ?>
            </div>
            <?php if ($grad): ?>
                <table class="w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="py-1"></th><th class="py-1">Account</th><th class="py-1">Registrar</th></tr></thead>
                    <tbody>
                        <?php foreach ($cmp as $label => [$mine, $theirs]): ?>
                            <?php $same = (string) $mine === (string) $theirs; ?>
                            <tr class="border-t border-slate-100">
                                <td class="py-2 text-slate-500"><?= esc($label) ?></td>
                                <td class="py-2 <?= $same ? '' : 'font-medium text-amber-700' ?>"><?= esc($label === 'Program' ? $a->program_code : $mine) ?></td>
                                <td class="py-2"><?= esc($label === 'Program' ? $a->program_code : $theirs) ?><?= $grad->honors && $label === 'Batch' ? ' · ' . esc($grad->honors) : '' ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-sm text-slate-500">This account isn't linked to the Registrar's list. Check the student number with the Registrar before approving.</p>
            <?php endif ?>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="mb-3 font-semibold">Employment history</h3>
            <?php if (! $jobs): ?><p class="text-sm text-slate-500">Nothing recorded.</p><?php endif ?>
            <ol class="space-y-3">
                <?php foreach ($jobs as $j): ?>
                    <li class="border-l-2 <?= $j->is_current ? 'border-brand-500' : 'border-slate-200' ?> pl-3 text-sm">
                        <p class="font-medium"><?= esc($j->position ?: ui_label('employmentStatus', $j->employment_status)) ?><?= $j->is_current ? ' <span class="ml-1 text-xs text-brand-700">Current</span>' : '' ?></p>
                        <?php if ($j->employer_name): ?><p class="text-slate-600"><?= esc($j->employer_name) ?> · <?= esc($j->industry) ?> · <?= esc($j->location_type === 'abroad' ? $j->country : 'Philippines') ?></p><?php endif ?>
                        <p class="text-xs text-slate-400"><?= esc($j->start_date ? date('M Y', strtotime($j->start_date)) : '') ?> – <?= esc($j->is_current ? 'Present' : ($j->end_date ? date('M Y', strtotime($j->end_date)) : '—')) ?></p>
                    </li>
                <?php endforeach ?>
            </ol>
        </section>

        <?php if ($studies || $eligs): ?>
            <section class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
                <h3 class="mb-3 font-semibold">Studies and eligibilities</h3>
                <ul class="space-y-1">
                    <?php foreach ($studies as $s): ?><li><?= esc($s->degree) ?> — <?= esc($s->school) ?></li><?php endforeach ?>
                    <?php foreach ($eligs as $e): ?><li><?= esc($e->name) ?><?= $e->rating ? ' · ' . esc($e->rating) . '%' : '' ?></li><?php endforeach ?>
                </ul>
            </section>
        <?php endif ?>
    </div>

    <aside class="space-y-6">
        <section class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
            <h3 class="mb-3 font-semibold">Contact</h3>
            <dl class="space-y-2">
                <div><dt class="text-slate-500">Email</dt><dd class="break-all"><?= esc($a->email ?? '—') ?></dd></div>
                <div><dt class="text-slate-500">Mobile</dt><dd><?= esc($a->contact_no ?? '—') ?></dd></div>
                <div><dt class="text-slate-500">Location</dt><dd><?= esc(implode(', ', array_filter([$a->city, $a->province, $a->country]))) ?: '—' ?></dd></div>
            </dl>
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
            <h3 class="mb-3 font-semibold">Account</h3>
            <dl class="space-y-2">
                <div><dt class="text-slate-500">Signed up</dt><dd><?= esc(date('M j, Y g:i A', strtotime($a->created_at))) ?></dd></div>
                <?php if ($a->verified_at): ?><div><dt class="text-slate-500"><?= $a->verification_status === 'rejected' ? 'Rejected' : 'Verified' ?></dt><dd><?= esc(date('M j, Y', strtotime($a->verified_at))) ?><?= $verifier ? ' by ' . esc($verifier->username ?? 'staff') : '' ?></dd></div><?php endif ?>
                <?php if ($a->rejection_reason): ?><div><dt class="text-slate-500">Reason</dt><dd><?= esc($a->rejection_reason) ?></dd></div><?php endif ?>
                <div><dt class="text-slate-500">Privacy consent</dt><dd><?= $consent ? 'v' . esc($consent->version) . ' on ' . esc(date('M j, Y', strtotime($consent->accepted_at))) : '<span class="text-red-600">None recorded</span>' ?></dd></div>
                <div><dt class="text-slate-500">Directory</dt><dd><?= $a->privacy_show_in_directory ? 'Listed' : 'Hidden' ?><?= $a->privacy_show_contact ? ', contact shown' : '' ?></dd></div>
            </dl>
        </section>
    </aside>
</div>
<?= $this->endSection() ?>
