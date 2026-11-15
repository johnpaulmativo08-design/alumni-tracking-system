<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>Hi <?= esc($name) ?>,</p>
<p>A staff account was created for you on the Northbridge Alumni Tracking System with the role <strong><?= esc($role) ?></strong>.</p>
<p><a href="<?= esc($url, 'attr') ?>" style="display:inline-block;background:#0f1b3d;color:#ffffff;padding:10px 18px;border-radius:999px;text-decoration:none;">Set my password</a></p>
<p style="font-size:13px;color:#64748b;">This link works once and expires in <?= (int) $days ?> days.</p>
<p>— Alumni Office</p>
<?= $this->endSection() ?>
