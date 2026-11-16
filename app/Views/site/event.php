<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'reunion', 'eyebrow' => date('l, F j, Y', strtotime($e->starts_at)), 'heading' => $e->title, 'crumb' => 'Events']) ?>
<section class="mx-auto grid max-w-6xl gap-10 px-4 py-14 lg:grid-cols-[1fr_20rem]">
    <div class="text-[17px] leading-[1.85] whitespace-pre-line text-[#1e2735]"><?= esc($e->description) ?></div>
    <aside class="card-pad self-start">
        <?php if ($e->status === 'cancelled'): ?><p class="mb-3"><?= status_badge('cancelled') ?></p><?php endif ?>
        <dl class="space-y-4 text-sm">
            <div class="flex gap-3"><?= icon('clock', 'mt-0.5 text-xl text-gold-600') ?><div><dt class="text-[#6b7585]">When</dt><dd class="font-medium"><?= esc(date('l, F j, Y', strtotime($e->starts_at))) ?><br><?= esc(date('g:i A', strtotime($e->starts_at))) ?><?= $e->ends_at ? ' – ' . esc(date('g:i A', strtotime($e->ends_at))) : '' ?></dd></div></div>
            <div class="flex gap-3"><?= icon('map-pin', 'mt-0.5 text-xl text-gold-600') ?><div><dt class="text-[#6b7585]">Where</dt><dd class="font-medium"><?= esc($e->venue) ?></dd></div></div>
            <div class="flex gap-3"><?= icon('users', 'mt-0.5 text-xl text-gold-600') ?><div><dt class="text-[#6b7585]">Attending</dt><dd class="font-medium"><?= $going ?> alumni<?= $e->capacity ? ' · ' . max(0, $e->capacity - $going) . ' seats left' : '' ?></dd></div></div>
        </dl>
        <?php if (auth()->loggedIn()): ?>
            <a href="<?= site_url('alumni/events/' . $e->id) ?>" class="btn-primary mt-6 w-full">RSVP in the alumni portal</a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>" class="btn-primary mt-6 w-full">Log in to RSVP</a>
            <p class="mt-2 text-center text-xs text-[#6b7585]">Not a member yet? <a href="<?= site_url('register') ?>" class="text-brand-700 underline">Join the network</a></p>
        <?php endif ?>
    </aside>
</section>
<?= $this->endSection() ?>
