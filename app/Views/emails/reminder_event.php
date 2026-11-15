<?= $this->extend('emails/layout') ?>
<?= $this->section('body') ?>
<p>Hi <?= esc($name) ?>,</p>
<p><?= $status === 'going' ? 'See you soon!' : 'Still thinking about it?' ?> <strong><?= esc($e->title) ?></strong> is on <strong><?= esc(date('l, F j \a\t g:i A', strtotime($e->starts_at))) ?></strong> at <?= esc($e->venue) ?>.</p>
<p><a href="<?= esc($url, 'attr') ?>" style="display:inline-block;background:#272d3c;color:#ffffff;padding:10px 18px;border-radius:999px;text-decoration:none;">Event details</a></p>
<p>— Alumni Office</p>
<?= $this->endSection() ?>
