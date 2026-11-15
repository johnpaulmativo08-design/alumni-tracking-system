<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<article class="max-w-3xl space-y-5 text-slate-700">
    <div>
        <p class="text-sm font-medium uppercase tracking-wide text-brand-600">Version <?= esc(config('Alumni')->consentVersion) ?></p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Data Privacy Notice</h1>
        <p class="mt-2 text-sm text-slate-500">Demo text for a fictional university. Not legal advice.</p>
    </div>

    <section>
        <h2 class="text-lg font-semibold text-slate-900">What we collect</h2>
        <p>Your name, student number, birthdate, sex, program and year of graduation (from the Registrar's records); your contact details, address and photo; your employment history, further studies and eligibilities; and your answers to graduate tracer surveys.</p>
    </section>
    <section>
        <h2 class="text-lg font-semibold text-slate-900">Why</h2>
        <p>To keep in touch with graduates, verify alumni accounts, run the CHED Graduate Tracer Study, measure graduate employability per program for accreditation and curriculum review, and share events and job opportunities.</p>
    </section>
    <section>
        <h2 class="text-lg font-semibold text-slate-900">Who can see it</h2>
        <p>Authorized staff of the Alumni Office and the Registrar, and deans for their own college. Reports use totals, not names. Other alumni only see what you allow in your privacy settings.</p>
    </section>
    <section>
        <h2 class="text-lg font-semibold text-slate-900">How long</h2>
        <p>While you keep your account, and up to five years after you close it, unless the law requires longer.</p>
    </section>
    <section>
        <h2 class="text-lg font-semibold text-slate-900">Your rights</h2>
        <p>Under the Data Privacy Act of 2012 (RA 10173) you may access, correct, download or ask us to delete your data, and object to processing. Contact the Data Protection Officer at <span class="font-medium">dpo@northbridge.test</span>.</p>
    </section>
</article>
<?= $this->endSection() ?>
