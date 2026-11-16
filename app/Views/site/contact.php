<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'registrar', 'eyebrow' => 'Contact and support', 'heading' => 'We are here to help', 'text' => 'Questions about your account, records, events or partnerships — the Office of Alumni Affairs replies within 2 working days.']) ?>
<section class="mx-auto grid max-w-6xl gap-10 px-4 py-14 lg:grid-cols-[1fr_22rem]">
    <form method="post" action="<?= site_url('contact') ?>" class="card-pad space-y-4">
        <?= csrf_field() ?>
        <div class="hidden" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <?= ui_input('name', 'Your name', null, ['required' => true, 'autocomplete' => 'name']) ?>
            <?= ui_input('email', 'Email', null, ['type' => 'email', 'required' => true, 'autocomplete' => 'email']) ?>
        </div>
        <?= ui_select('topic', 'Topic', ['general' => 'General question', 'account' => 'My alumni account', 'records' => 'Records and certificates', 'events' => 'Events and reunions', 'partnership' => 'Partnerships and hiring'], 'general', true, null) ?>
        <?= ui_input('message', 'Message', null, ['type' => 'textarea', 'rows' => 6, 'required' => true, 'minlength' => 10]) ?>
        <button class="btn-primary btn-lg"><?= icon('send') ?>Send message</button>
    </form>
    <aside class="space-y-5">
        <div class="panel"><p class="font-serif text-lg font-semibold text-brand-900">Office of Alumni Affairs</p><p class="mt-2 text-sm leading-relaxed text-[#4d5869]">Administration Building, 2nd floor<br>McArthur Highway, Dau, Mabalacat City, Pampanga</p></div>
        <div class="panel text-sm"><p class="font-semibold text-brand-900">Office hours</p><p class="mt-1 text-[#4d5869]">Monday to Friday, 8:00 AM – 5:00 PM</p><p class="mt-3"><?= icon('mail') ?> alumni@northbridge.test</p><p><?= icon('phone') ?> (045) 000 1952</p></div>
    </aside>
</section>
<?= $this->endSection() ?>
