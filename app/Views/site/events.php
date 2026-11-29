<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'reunion', 'eyebrow' => 'Events and reunions', 'heading' => 'Come home to Northbridge', 'text' => 'Homecomings, batch reunions, career talks and campus visits. Alumni RSVP through the alumni portal.']) ?>
<section class="mx-auto max-w-6xl px-4 py-14">
    <h2 class="section-title mb-5">Upcoming</h2>
    <?php if (! $upcoming): ?><?= empty_state('calendar', 'No upcoming events yet', 'New events are announced through the newsroom and the alumni portal.') ?><?php endif ?>
    <div class="grid gap-5 md:grid-cols-2">
        <?php foreach ($upcoming as $i => $e): ?>
            <a href="<?= site_url('events/' . $e->id) ?>" class="card group overflow-hidden">
                <div class="photo photo-shade h-36"><img src="<?= campus_img(['reunion', 'hall', 'graduation', 'library'][$i % 4]) ?>" alt="">
                    <div class="absolute bottom-3 left-4 z-[1] text-white"><p class="text-sm text-gold-300"><?= esc(date('l, F j', strtotime($e->starts_at))) ?></p></div>
                </div>
                <div class="p-5">
                    <p class="font-serif text-xl font-semibold text-brand-900 <?= $e->status === 'cancelled' ? 'line-through opacity-60' : '' ?>"><?= esc($e->title) ?></p>
                    <p class="mt-1 text-sm text-[#566173]"><?= icon('clock') ?> <?= esc(date('g:i A', strtotime($e->starts_at))) ?> · <?= icon('map-pin') ?> <?= esc($e->venue) ?></p>
                    <div class="mt-4 flex items-center justify-between"><span class="text-sm text-[#566173]"><?= (int) $e->going ?> alumni going</span><span class="go">Details <?= icon('arrow-right') ?></span></div>
                </div>
            </a>
        <?php endforeach ?>
    </div>
    <?php if ($past): ?>
        <h2 class="section-title mt-14 mb-5">Recent events</h2>
        <div class="divide-y-[1.5px] divide-sand border-y-[1.5px] border-sand">
            <?php foreach ($past as $e): ?>
                <div class="flex items-center gap-4 py-4"><?= view('partials/date_tile', ['date' => $e->starts_at, 'dark' => false]) ?><div><p class="font-semibold text-brand-900"><?= esc($e->title) ?></p><p class="text-sm text-[#566173]"><?= (int) $e->going ?> attended · <?= esc($e->venue) ?></p></div></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
