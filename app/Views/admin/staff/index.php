<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $roleOpts = array_intersect_key(array_map(static fn ($g) => $g['title'], $groups), array_flip(['superadmin', 'officer', 'registrar', 'dean'])); ?>
<div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
    <div class="table-wrap overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Staff member</th><th>Role</th><th>Last active</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($rows as $s): ?>
                    <?php $self = (int) $s->id === (int) auth()->id(); $banned = $s->status === 'banned'; ?>
                    <tr>
                        <td><p class="font-medium text-brand-900"><?= esc($s->username) ?><?= $self ? ' <span class="badge-gold ml-1">You</span>' : '' ?></p><p class="text-xs text-stone-500"><?= esc($s->email) ?></p></td>
                        <td>
                            <?php if ($self): ?>
                                <span class="badge-navy"><?= esc($groups[$s->group]['title']) ?></span>
                            <?php else: ?>
                                <form method="post" action="<?= site_url("admin/staff/{$s->id}/role") ?>" class="flex flex-wrap items-center gap-2">
                                    <?= csrf_field() ?>
                                    <select name="role" class="input w-auto !py-1.5" onchange="this.form.querySelector('[data-college]').hidden = this.value !== 'dean'">
                                        <?php foreach ($roleOpts as $k => $l): ?><option value="<?= $k ?>" <?= $s->group === $k ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?>
                                    </select>
                                    <select name="college_id" data-college class="input w-auto !py-1.5" <?= $s->group === 'dean' ? '' : 'hidden' ?>>
                                        <option value="">College…</option>
                                        <?php foreach ($colleges as $cid => $cn): ?><option value="<?= $cid ?>" <?= in_array((string) $cid, explode(',', (string) $s->college_ids), true) ? 'selected' : '' ?>><?= esc($cn) ?></option><?php endforeach ?>
                                    </select>
                                    <button class="btn-ghost btn-sm">Save</button>
                                </form>
                                <?php if ($s->colleges): ?><p class="mt-1 text-xs text-stone-500"><?= icon('building') ?> <?= esc($s->colleges) ?></p><?php endif ?>
                            <?php endif ?>
                        </td>
                        <td class="text-stone-500"><?= esc($s->last_active ? time_ago($s->last_active) : 'Never') ?></td>
                        <td><?= $banned ? '<span class="badge-red">' . icon('ban') . 'Disabled</span>' : '<span class="badge-green">' . icon('circle-check') . 'Active</span>' ?></td>
                        <td class="text-right">
                            <?php if (! $self): ?>
                                <form method="post" action="<?= site_url("admin/staff/{$s->id}/toggle") ?>"><?= csrf_field() ?><button class="btn btn-sm <?= $banned ? 'text-emerald-700 hover:bg-emerald-50' : 'text-red-700 hover:bg-red-50' ?>" data-confirm="<?= $banned ? 'Enable this account?' : 'Disable this account? They will be logged out and unable to log in.' ?>"><?= $banned ? 'Enable' : 'Disable' ?></button></form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <aside class="card-pad self-start">
        <h3 class="section-title mb-4">Add staff member</h3>
        <form method="post" action="<?= site_url('admin/staff') ?>" class="space-y-3">
            <?= csrf_field() ?>
            <div><label class="label" for="s-email">Email</label><input id="s-email" name="email" type="email" required value="<?= esc(old('email') ?? '') ?>" class="input"></div>
            <div><label class="label" for="s-user">Username</label><input id="s-user" name="username" required minlength="3" maxlength="30" value="<?= esc(old('username') ?? '') ?>" class="input" placeholder="dean.cba"></div>
            <div><label class="label" for="s-role">Role</label>
                <select id="s-role" name="role" class="input" onchange="document.getElementById('s-college-wrap').hidden = this.value !== 'dean'">
                    <?php foreach ($roleOpts as $k => $l): ?><option value="<?= $k ?>" <?= (old('role') ?? 'officer') === $k ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?>
                </select>
            </div>
            <div id="s-college-wrap" <?= old('role') === 'dean' ? '' : 'hidden' ?>><label class="label" for="s-college">College</label><select id="s-college" name="college_id" class="input"><option value="">Choose…</option><?php foreach ($colleges as $cid => $cn): ?><option value="<?= $cid ?>"><?= esc($cn) ?></option><?php endforeach ?></select></div>
            <button class="btn-primary w-full"><?= icon('user-plus') ?>Create and send invite</button>
            <p class="text-xs text-stone-500">They'll get an email link to set their own password.</p>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
