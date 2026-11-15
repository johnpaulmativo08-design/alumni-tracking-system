<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>Hi <?= esc($a->first_name) ?>,</p>
<?php if ($status === 'verified'): ?>
    <p>Good news — your alumni account is now <strong>verified</strong>. You can answer graduate tracer surveys, RSVP to events and use the alumni directory and job board.</p>
    <p><a href="<?= site_url('login') ?>" style="display:inline-block;background:#2a56b8;color:#ffffff;padding:10px 18px;border-radius:8px;text-decoration:none;">Log in</a></p>
<?php else: ?>
    <p>We couldn't verify your alumni account yet.</p>
    <p><strong>Reason:</strong> <?= esc($reason) ?></p>
    <p>If you think this is a mistake, reply to this email or visit the Alumni Office with a valid ID.</p>
<?php endif ?>
<p>— Alumni Office</p>
<?= $this->endSection() ?>
