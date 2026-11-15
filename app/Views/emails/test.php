<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>This is a test email from the Northbridge Alumni Tracking System, sent <?= esc($when) ?>.</p>
<p>If you can read this, email sending works. Invites, verification notices and reminders will arrive the same way.</p>
<?= $this->endSection() ?>
