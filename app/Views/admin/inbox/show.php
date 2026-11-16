<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?><a href="<?= site_url('admin/inbox') ?>" class="btn-secondary"><?= icon('arrow-left') ?>Inbox</a><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="grid max-w-5xl gap-6 lg:grid-cols-[1fr_18rem]">
    <article class="card-pad">
        <p class="text-sm text-[#566173]"><?= esc(\App\Controllers\Admin\Inbox::TOPICS[$m->topic]) ?> · <?= esc(date('F j, Y g:i A', strtotime($m->created_at))) ?></p>
        <div class="mt-4 leading-relaxed whitespace-pre-line text-[#1e2735]"><?= esc($m->message) ?></div>
    </article>
    <aside class="space-y-4">
        <div class="panel text-sm"><p class="font-semibold text-brand-900"><?= esc($m->name) ?></p><p class="break-all text-[#4d5869]"><?= esc($m->email) ?></p></div>
        <a href="mailto:<?= esc($m->email, 'attr') ?>?subject=<?= rawurlencode('Re: your message to the Northbridge Alumni Office') ?>" class="btn-primary w-full"><?= icon('mail') ?>Reply by email</a>
        <form method="post" action="<?= site_url("admin/inbox/{$m->id}/status") ?>"><?= csrf_field() ?>
            <?php if ($m->status !== 'replied'): ?><button name="status" value="replied" class="btn-success w-full"><?= icon('check') ?>Mark as replied</button>
            <?php else: ?><button name="status" value="read" class="btn-secondary w-full">Mark as not replied</button><?php endif ?>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
