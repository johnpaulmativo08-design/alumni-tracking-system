<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>Hi <?= esc($name) ?>,</p>
<p>The Northbridge State University Alumni Office has created your alumni account. Set your password to start using the alumni portal — update your career, answer the graduate tracer survey, and see events and job openings.</p>
<p><a href="<?= esc($url, 'attr') ?>" style="display:inline-block;background:#2a56b8;color:#ffffff;padding:10px 18px;border-radius:8px;text-decoration:none;">Set my password</a></p>
<p style="font-size:13px;color:#64748b;">This link works once and expires in <?= (int) $days ?> days. If you didn't expect this email, you can ignore it.</p>
<p>— Alumni Office</p>
<?= $this->endSection() ?>
