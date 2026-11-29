<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $types = \App\Controllers\Alumni\Jobs::TYPES; ?>
<div class="mb-5 flex flex-wrap gap-1 border-b-[1.5px] border-sand">
    <?php foreach (['pending' => ['In review', 'clock'], 'approved' => ['Live', 'circle-check'], 'rejected' => ['Rejected', 'circle-x'], 'closed' => ['Closed', 'lock']] as $k => [$l, $ic]): ?>
        <a href="<?= site_url('admin/jobs?status=' . $k) ?>" class="tab <?= $status === $k ? 'tab-active' : '' ?>"><?= icon($ic) ?><?= $l ?> <span class="ml-1 rounded-full bg-cream-100 px-1.5 text-xs"><?= (int) ($counts[$k] ?? 0) ?></span></a>
    <?php endforeach ?>
</div>
<?php if (! $rows): ?>
    <?= empty_state($status === 'pending' ? 'mood-smile' : 'briefcase', $status === 'pending' ? 'Nothing to review' : 'No posts here', $status === 'pending' ? 'New job posts from alumni will wait here for your approval.' : '') ?>
<?php else: ?>
    <div class="table-wrap overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Job</th><th>Location</th><th>Type</th><th>Posted by</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($rows as $j): ?>
                    <tr>
                        <td><a href="<?= site_url('admin/jobs/' . $j->id) ?>" class="font-medium text-brand-900 hover:underline"><?= esc($j->title) ?></a><p class="text-xs text-stone-500"><?= esc($j->company) ?></p></td>
                        <td><?= esc($j->location) ?></td>
                        <td><?= esc($types[$j->employment_type]) ?></td>
                        <td class="text-stone-500"><?= esc($j->poster_email ?? 'Alumni Office') ?></td>
                        <td class="text-stone-500"><?= esc(time_ago($j->created_at)) ?></td>
                        <td class="text-right"><a href="<?= site_url('admin/jobs/' . $j->id) ?>" class="btn-secondary btn-sm"><?= $status === 'pending' ? 'Review' : 'Open' ?></a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
