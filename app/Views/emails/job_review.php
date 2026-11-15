<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>Hi,</p>
<?php if ($status === 'approved'): ?>
    <p>Your job post <strong><?= esc($j->title) ?></strong> at <?= esc($j->company) ?> is now live on the Northbridge alumni job board. Thank you for opening doors for fellow alumni!</p>
    <p><a href="<?= site_url('alumni/jobs/' . $j->id) ?>" style="display:inline-block;background:#14284b;color:#ffffff;padding:10px 18px;border-radius:999px;text-decoration:none;">View post</a></p>
<?php else: ?>
    <p>We couldn't publish your job post <strong><?= esc($j->title) ?></strong>.</p>
    <?php if ($reason): ?><p><strong>Note from the Alumni Office:</strong> <?= esc($reason) ?></p><?php endif ?>
    <p>You can edit the post and send it for review again.</p>
<?php endif ?>
<p>— Alumni Office</p>
<?= $this->endSection() ?>
