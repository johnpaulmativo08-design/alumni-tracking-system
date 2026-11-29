<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $levels = ['bachelor' => 'Bachelor\'s', 'master' => 'Master\'s', 'doctorate' => 'Doctorate']; ?>
<div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
    <div class="space-y-4">
        <?php foreach ($colleges as $c): ?>
            <details class="card group" open>
                <summary class="flex cursor-pointer list-none items-center gap-3 p-4">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-800 text-xs font-bold text-gold-300"><?= esc($c->code) ?></span>
                    <span class="flex-1"><span class="block font-serif text-lg font-semibold text-brand-900"><?= esc($c->name) ?></span><span class="text-xs text-stone-500"><?= count($byCollege[$c->id] ?? []) ?> programs</span></span>
                    <?= icon('chevron-down', 'text-stone-400 transition group-open:rotate-180') ?>
                </summary>
                <div class="border-t-[1.5px] border-sand">
                    <form method="post" action="<?= site_url('admin/programs/colleges/' . $c->id) ?>" class="flex flex-wrap items-end gap-2 bg-cream/50 px-4 py-3">
                        <?= csrf_field() ?>
                        <div><label class="label text-xs">Code</label><input name="code" value="<?= esc($c->code) ?>" class="input w-24 !py-1.5"></div>
                        <div class="min-w-48 flex-1"><label class="label text-xs">College name</label><input name="name" value="<?= esc($c->name) ?>" class="input !py-1.5"></div>
                        <button class="btn-ghost btn-sm">Rename</button>
                    </form>
                    <table class="data-table">
                        <thead><tr><th>Code</th><th>Program</th><th>Graduates</th><th>Alumni</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($byCollege[$c->id] ?? [] as $p): ?>
                                <tr>
                                    <td class="font-mono text-xs"><?= esc($p->code) ?></td>
                                    <td><?= esc($p->name) ?><span class="block text-xs text-stone-500"><?= esc($levels[$p->degree_level]) ?></span></td>
                                    <td><?= number_format($p->graduates) ?></td><td><?= number_format($p->alumni) ?></td>
                                    <td><?= $p->is_active ? '<span class="badge-green">Active</span>' : '<span class="badge-gray">Inactive</span>' ?></td>
                                    <td class="text-right">
                                        <details data-menu class="relative inline-block text-left">
                                            <summary class="btn-ghost btn-sm cursor-pointer list-none">Edit</summary>
                                            <form method="post" action="<?= site_url('admin/programs/' . $p->id) ?>" class="absolute right-0 z-10 mt-1 w-80 space-y-2 rounded-2xl border-[1.5px] border-sand bg-white p-4 shadow-[var(--shadow-pop)]">
                                                <?= csrf_field() ?><input type="hidden" name="college_id" value="<?= $c->id ?>">
                                                <input name="code" value="<?= esc($p->code) ?>" class="input" aria-label="Code">
                                                <input name="name" value="<?= esc($p->name) ?>" class="input" aria-label="Name">
                                                <select name="degree_level" class="input" aria-label="Level"><?php foreach ($levels as $k => $l): ?><option value="<?= $k ?>" <?= $p->degree_level === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
                                                <select name="is_active" class="input" aria-label="Status"><option value="1" <?= $p->is_active ? 'selected' : '' ?>>Active</option><option value="0" <?= $p->is_active ? '' : 'selected' ?>>Inactive (hidden from new records)</option></select>
                                                <button class="btn-primary btn-sm w-full">Save</button>
                                            </form>
                                        </details>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </details>
        <?php endforeach ?>
    </div>
    <aside class="space-y-6 self-start">
        <form method="post" action="<?= site_url('admin/programs') ?>" class="card-pad space-y-3">
            <?= csrf_field() ?>
            <h3 class="section-title">Add program</h3>
            <select name="college_id" required class="input" aria-label="College"><option value="">College…</option><?php foreach ($colleges as $c): ?><option value="<?= $c->id ?>"><?= esc($c->name) ?></option><?php endforeach ?></select>
            <input name="code" required placeholder="Code, e.g. BSIS" class="input" aria-label="Code">
            <input name="name" required placeholder="Bachelor of Science in…" class="input" aria-label="Name">
            <select name="degree_level" class="input" aria-label="Level"><?php foreach ($levels as $k => $l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach ?></select>
            <button class="btn-primary w-full"><?= icon('plus') ?>Add program</button>
        </form>
        <form method="post" action="<?= site_url('admin/programs/colleges') ?>" class="card-pad space-y-3">
            <?= csrf_field() ?>
            <h3 class="section-title">Add college</h3>
            <input name="code" required placeholder="Code, e.g. CAS" class="input" aria-label="Code">
            <input name="name" required placeholder="College of Arts and Sciences" class="input" aria-label="Name">
            <button class="btn-secondary w-full"><?= icon('plus') ?>Add college</button>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
