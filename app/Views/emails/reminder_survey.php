<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>Hi <?= esc($name) ?>,</p>
<p>The <strong><?= esc($s->title) ?></strong> closes on <strong><?= esc(date('F j', strtotime($s->closes_at))) ?></strong>. It takes about five minutes, and your answers help Northbridge keep its programs relevant and accredited.</p>
<p><a href="<?= esc($url, 'attr') ?>" style="display:inline-block;background:#14284b;color:#ffffff;padding:10px 18px;border-radius:999px;text-decoration:none;">Answer the survey</a></p>
<p style="font-size:13px;color:#64748b;">You're receiving this because you're a verified Northbridge alumnus in the survey's batch range.</p>
<p>— Alumni Office</p>
<?= $this->endSection() ?>
