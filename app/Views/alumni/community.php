<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php $kinds = \App\Controllers\Alumni\Community::KINDS; $verified = $me->verification_status === 'verified'; ?>
<div class="grid gap-8 lg:grid-cols-[1fr_18rem]">
    <div>
        <h1 class="page-title">Alumni community</h1>
        <p class="muted mt-1">News, wins and questions from fellow Northbridgers.</p>

        <?php if ($verified): ?>
            <form method="post" action="<?= site_url('alumni/community') ?>" class="card mt-6 p-4">
                <?= csrf_field() ?>
                <div class="flex gap-3">
                    <?= initials_avatar($me->first_name, $me->last_name, 'h-10 w-10 text-sm', $me->photo_path ? site_url('media/photo/' . $me->id) : null) ?>
                    <label class="sr-only" for="post-body">Share with the community</label>
                    <textarea id="post-body" name="body" rows="3" maxlength="2000" required class="input flex-1 resize-y" placeholder="Share a career update, an achievement, or ask your fellow alumni…"><?= esc(old('body') ?? '') ?></textarea>
                </div>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 pl-[3.25rem]">
                    <div class="flex flex-wrap gap-1.5" role="radiogroup" aria-label="Post type">
                        <?php foreach ($kinds as $k => [$label, $ic]): ?>
                            <label class="cursor-pointer"><input type="radio" name="kind" value="<?= $k ?>" <?= (old('kind') ?? 'update') === $k ? 'checked' : '' ?> class="peer sr-only"><span class="badge-gray !py-1 transition peer-checked:!bg-brand-800 peer-checked:!text-white peer-checked:!ring-brand-800 peer-focus-visible:ring-2"><?= icon($ic) ?><?= $label ?></span></label>
                        <?php endforeach ?>
                    </div>
                    <button class="btn-primary btn-sm"><?= icon('send') ?>Post</button>
                </div>
            </form>
        <?php else: ?>
            <div class="panel mt-6 text-sm"><?= icon('lock') ?> You can read the community now; posting opens once your account is verified.</div>
        <?php endif ?>

        <div class="mt-6 mb-4 flex flex-wrap gap-1 border-b-[1.5px] border-sand">
            <a href="<?= site_url('alumni/community') ?>" class="tab <?= ! $kind && ! $mine ? 'tab-active' : '' ?>">All posts</a>
            <?php foreach ($kinds as $k => [$label, $ic]): ?><a href="<?= site_url('alumni/community?kind=' . $k) ?>" class="tab <?= $kind === $k ? 'tab-active' : '' ?>"><?= icon($ic) ?><?= $label ?>s</a><?php endforeach ?>
            <a href="<?= site_url('alumni/community?show=mine') ?>" class="tab <?= $mine ? 'tab-active' : '' ?>">My posts</a>
        </div>

        <?php if (! $posts): ?><?= empty_state('messages', 'No posts here yet', 'Be the first to share something with your fellow alumni.') ?><?php endif ?>
        <div class="space-y-4">
            <?php foreach ($posts as $post): ?>
                <article class="rounded-xl border-[1.5px] border-sand bg-white p-5 shadow-[var(--shadow-card)]">
                    <header class="flex items-start gap-3">
                        <?= initials_avatar($post->first_name, $post->last_name, 'h-10 w-10 text-sm', $post->photo_path ? site_url('media/photo/' . $post->author_id) : null) ?>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-brand-900"><?= esc("{$post->first_name} {$post->last_name}") ?></p>
                            <p class="text-xs text-[#6b7585]"><?= esc($post->program) ?> · Batch <?= esc($post->batch_year) ?> · <?= esc(time_ago($post->created_at)) ?></p>
                        </div>
                        <span class="<?= $post->kind === 'achievement' ? 'badge-gold' : ($post->kind === 'opportunity' ? 'badge-green' : 'badge-gray') ?>"><?= icon($kinds[$post->kind][1]) ?><?= $kinds[$post->kind][0] ?></span>
                    </header>
                    <p class="mt-3 leading-relaxed whitespace-pre-line text-[#1e2735]"><?= esc($post->body) ?></p>
                    <footer class="mt-3 flex justify-end gap-1 text-sm">
                        <?php if ((int) $post->author_id === (int) $me->id): ?>
                            <form method="post" action="<?= site_url("alumni/community/{$post->id}/delete") ?>"><?= csrf_field() ?><button class="btn-ghost btn-sm !text-[#8a2a24]" data-confirm="Delete your post?"><?= icon('trash') ?>Delete</button></form>
                        <?php elseif ($post->i_reported): ?>
                            <span class="px-2 text-xs text-[#6b7585]"><?= icon('flag') ?> Reported</span>
                        <?php else: ?>
                            <form method="post" action="<?= site_url("alumni/community/{$post->id}/report") ?>"><?= csrf_field() ?><input type="hidden" name="reason" value="Inappropriate content"><button class="btn-ghost btn-sm !text-[#6b7585]" data-confirm="Report this post to the Alumni Office?"><?= icon('flag') ?>Report</button></form>
                        <?php endif ?>
                    </footer>
                </article>
            <?php endforeach ?>
        </div>
    </div>
    <aside class="space-y-5 lg:pt-14">
        <div class="photo photo-shade overflow-hidden rounded-xl">
            <img src="<?= campus_img('reunion') ?>" alt="" class="h-40">
            <div class="absolute inset-x-0 bottom-0 z-[1] p-4 text-white"><p class="text-xs text-gold-300">Your batch</p><p class="font-serif text-xl font-semibold"><?= esc($me->program_code) ?> · <?= esc($me->batch_year) ?></p><p class="text-sm text-brand-100"><?= $batchCount ?> classmates on Northbridge</p></div>
        </div>
        <a href="<?= site_url('alumni/directory?batch=' . $me->batch_year . '&program=' . $me->program_id) ?>" class="btn-secondary w-full"><?= icon('users') ?>Find my batchmates</a>
        <div class="panel text-sm"><p class="font-semibold text-brand-900">Community guidelines</p><ul class="mt-2 list-disc space-y-1 pl-5 text-[#4d5869]"><li>Be kind and respectful.</li><li>No spam, fees or selling.</li><li>Keep personal data private.</li></ul></div>
    </aside>
</div>
<?= $this->endSection() ?>
