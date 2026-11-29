<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?= view('partials/page_hero', ['img' => 'library', 'eyebrow' => 'About the Alumni Association', 'heading' => 'A lifelong community of Northbridgers', 'text' => 'The Northbridge State University Alumni Association connects graduates with each other and with the university that shaped them.']) ?>

<section class="mx-auto grid max-w-7xl gap-12 px-4 py-20 lg:grid-cols-[1.2fr_1fr]">
    <div>
        <p class="eyebrow">Our mission</p>
        <h2 class="mt-3 font-serif text-3xl font-semibold text-brand-900">Keep every graduate connected, supported and heard.</h2>
        <p class="lead mt-5">We help alumni stay in touch with classmates, grow their careers, and give back to the next generation of Northbridgers. Through the Graduate Tracer Study, alumni also guide how the university improves its programs.</p>
        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            <div><p class="font-serif text-xl font-semibold text-brand-900">Vision</p><p class="mt-2 text-sm leading-relaxed text-[#4d5869]">A university whose graduates remain its proudest partners — engaged, successful and generous with their time and talent.</p></div>
            <div><p class="font-serif text-xl font-semibold text-brand-900">Core values</p><p class="mt-2 text-sm leading-relaxed text-[#4d5869]">Excellence, service, integrity, and a sense of belonging that lasts long after graduation day.</p></div>
        </div>
    </div>
    <aside class="panel self-start !p-7">
        <p class="eyebrow">By the numbers</p>
        <dl class="mt-5 grid grid-cols-2 gap-6">
            <div><dt class="text-sm text-[#566173]">Graduates on record</dt><dd class="font-serif text-3xl font-semibold text-brand-900"><?= number_format($facts['graduates']) ?></dd></div>
            <div><dt class="text-sm text-[#566173]">Verified members</dt><dd class="font-serif text-3xl font-semibold text-brand-900"><?= number_format($facts['members']) ?></dd></div>
            <div><dt class="text-sm text-[#566173]">Degree programs</dt><dd class="font-serif text-3xl font-semibold text-brand-900"><?= $facts['programs'] ?></dd></div>
            <div><dt class="text-sm text-[#566173]">Batches represented</dt><dd class="font-serif text-3xl font-semibold text-brand-900"><?= $facts['batches'] ?></dd></div>
        </dl>
        <p class="mt-5 text-xs text-[#6b7585]">Figures update live from university records.</p>
    </aside>
</section>

<section class="pattern-navy">
    <div class="mx-auto max-w-7xl px-4 py-20">
        <?= view('partials/section_head', ['eyebrow' => 'What we do', 'heading' => 'Services for alumni', 'light' => true]) ?>
        <div class="grid gap-6 md:grid-cols-3">
            <?php foreach ([
                ['clipboard-check', 'Graduate Tracer Study', 'Our yearly CHED tracer study measures graduate employability and shapes curriculum reviews.'],
                ['calendar-event', 'Homecomings and reunions', 'The Grand Alumni Homecoming every December, plus batch and college reunions throughout the year.'],
                ['briefcase', 'Careers and mentoring', 'A job board for alumni and partner employers, career talks, and mentoring for new graduates.'],
                ['file-certificate', 'Records and certificates', 'Alumni certificates, alumni ID cards and copies of academic records through the portal.'],
                ['heart-handshake', 'Giving back', 'The Alumni Scholarship Fund supports deserving students every school year.'],
                ['award', 'Recognition', 'The Outstanding Alumni Awards honor graduates who made their mark in their profession and community.'],
            ] as [$ic, $t, $d]): ?>
                <div class="rounded-xl border-[1.5px] border-white/20 bg-white/5 p-6">
                    <?= icon($ic, 'text-3xl text-gold-300') ?>
                    <p class="mt-4 font-serif text-xl font-semibold text-white"><?= esc($t) ?></p>
                    <p class="mt-2 text-sm leading-relaxed text-brand-200"><?= esc($d) ?></p>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 text-center">
    <h2 class="font-serif text-3xl font-semibold text-brand-900">Ready to reconnect?</h2>
    <p class="mx-auto mt-3 max-w-xl text-[#4d5869]">Verify your graduate record in a few minutes and unlock the alumni portal.</p>
    <div class="mt-6 flex justify-center gap-3"><a href="<?= site_url('register') ?>" class="btn-primary btn-lg">Join the network</a><a href="<?= site_url('contact') ?>" class="btn-secondary btn-lg">Contact the Alumni Office</a></div>
</section>
<?= $this->endSection() ?>
