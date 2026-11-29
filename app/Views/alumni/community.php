<?= $this->extend('layouts/alumni') ?>
<?= $this->section('content') ?>
<?php
$kinds    = \App\Controllers\Alumni\Community::KINDS;
$verified = $me->verification_status === 'verified';
$plural   = ['update' => 'Updates', 'achievement' => 'Achievements', 'question' => 'Questions', 'opportunity' => 'Opportunities'];
// Per-kind colours: chip, accent stripe, avatar ring, card tint for the header line
$tone = [
    'update'      => ['chip' => 'bg-brand-50 text-brand-700 ring-brand-200', 'bar' => 'bg-brand-500', 'ring' => 'ring-brand-200', 'on' => 'peer-checked:!bg-brand-700 peer-checked:!text-white peer-checked:!ring-brand-700', 'lead' => 'shared an update'],
    'achievement' => ['chip' => 'bg-gold-100 text-gold-800 ring-gold-300', 'bar' => 'bg-gold-500', 'ring' => 'ring-gold-300', 'on' => 'peer-checked:!bg-gold-500 peer-checked:!text-white peer-checked:!ring-gold-500', 'lead' => 'celebrated an achievement'],
    'question'    => ['chip' => 'bg-violet-50 text-violet-700 ring-violet-200', 'bar' => 'bg-violet-500', 'ring' => 'ring-violet-200', 'on' => 'peer-checked:!bg-violet-600 peer-checked:!text-white peer-checked:!ring-violet-600', 'lead' => 'asked the community'],
    'opportunity' => ['chip' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'bar' => 'bg-emerald-500', 'ring' => 'ring-emerald-200', 'on' => 'peer-checked:!bg-emerald-600 peer-checked:!text-white peer-checked:!ring-emerald-600', 'lead' => 'shared an opportunity'],
];
?>
<div class="grid gap-8 lg:grid-cols-[minmax(0,42rem)_18rem] lg:justify-center">
    <div class="min-w-0">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Northbridge network</p>
                <h1 class="page-title mt-2">Alumni community</h1>
                <p class="muted mt-1">News, wins and questions from fellow Northbridgers.</p>
            </div>
        </div>

        <?php if ($verified): ?>
            <form method="post" action="<?= site_url('alumni/community') ?>" class="card mt-6 overflow-hidden">
                <?= csrf_field() ?>
                <div class="flex gap-3 p-4 sm:p-5">
                    <?= initials_avatar($me->first_name, $me->last_name, 'h-12 w-12 text-base', $me->photo_path ? site_url('media/photo/' . $me->id) : null) ?>
                    <div class="min-w-0 flex-1">
                        <label class="text-sm font-semibold text-brand-900" for="post-body">What's new, <?= esc($me->first_name) ?>?</label>
                        <textarea id="post-body" name="body" rows="2" maxlength="2000" required class="mt-1.5 block w-full resize-none rounded-xl border-[1.5px] border-sand bg-[#f3f5f8] px-4 py-3 text-[15px] text-ink transition-all placeholder:text-[#8b95a5] focus:min-h-28 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100 focus:outline-none" placeholder="Share a career update, celebrate a win, or ask your fellow alumni…"><?= esc(old('body') ?? '') ?></textarea>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t-[1.5px] border-sand bg-[#f8fafc] px-4 py-3 sm:px-5">
                    <div class="flex flex-wrap gap-1.5" role="radiogroup" aria-label="Post type">
                        <?php foreach ($kinds as $k => [$label, $ic]): ?>
                            <label class="cursor-pointer"><input type="radio" name="kind" value="<?= $k ?>" <?= (old('kind') ?? 'update') === $k ? 'checked' : '' ?> class="peer sr-only"><span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[13px] font-semibold ring-1 transition hover:-translate-y-px <?= $tone[$k]['chip'] ?> <?= $tone[$k]['on'] ?> peer-focus-visible:outline-2 peer-focus-visible:outline-gold-500"><?= icon($ic) ?><?= $label ?></span></label>
                        <?php endforeach ?>
                    </div>
                    <button class="btn-primary"><?= icon('send') ?>Post</button>
                </div>
            </form>
        <?php else: ?>
            <div class="panel mt-6 text-sm"><?= icon('lock') ?> You can read the community now; posting opens once your account is verified.</div>
        <?php endif ?>

        <nav aria-label="Filter posts" class="mt-6 mb-4 flex flex-wrap gap-2">
            <?php $pill = static fn (bool $on) => $on ? 'bg-brand-800 text-white ring-brand-800' : 'bg-white text-[#4d5869] ring-sand hover:ring-brand-300 hover:text-brand-800'; ?>
            <a href="<?= site_url('alumni/community') ?>" class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold ring-[1.5px] transition <?= $pill(! $kind && ! $mine) ?>"><?= icon('layout-list') ?>All posts</a>
            <?php foreach ($kinds as $k => [$label, $ic]): ?>
                <a href="<?= site_url('alumni/community?kind=' . $k) ?>" class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold ring-[1.5px] transition <?= $pill($kind === $k) ?>"><?= icon($ic) ?><?= $plural[$k] ?></a>
            <?php endforeach ?>
            <a href="<?= site_url('alumni/community?show=mine') ?>" class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold ring-[1.5px] transition <?= $pill($mine) ?>"><?= icon('user') ?>My posts</a>
        </nav>

        <?php if (! $posts): ?><?= empty_state('messages', 'No posts here yet', 'Be the first to share something with your fellow alumni.') ?><?php endif ?>
        <div class="space-y-4">
            <?php foreach ($posts as $i => $post): $t = $tone[$post->kind]; $isMine = (int) $post->author_id === (int) $me->id; ?>
                <article class="enter group relative overflow-hidden rounded-2xl border-[1.5px] border-sand bg-white shadow-[var(--shadow-card)] transition duration-300 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-[var(--shadow-pop)] motion-reduce:transition-none motion-reduce:hover:translate-y-0" style="animation-delay: <?= min($i, 8) * 40 ?>ms">
                    <span class="absolute inset-y-0 left-0 w-1 <?= $t['bar'] ?>" aria-hidden="true"></span>
                    <header class="flex items-start gap-3 px-5 pt-5 pl-6">
                        <span class="rounded-full ring-[3px] <?= $t['ring'] ?>"><?= initials_avatar($post->first_name, $post->last_name, 'h-12 w-12 text-base', $post->photo_path ? site_url('media/photo/' . $post->author_id) : null) ?></span>
                        <div class="min-w-0 flex-1">
                            <p class="leading-snug"><span class="text-[15px] font-bold text-brand-900"><?= esc("{$post->first_name} {$post->last_name}") ?></span><?php if ($isMine): ?> <span class="rounded bg-brand-50 px-1.5 py-0.5 text-[11px] font-semibold text-brand-700">You</span><?php endif ?> <span class="text-[#566173]"><?= $t['lead'] ?></span></p>
                            <p class="mt-0.5 flex flex-wrap items-center gap-x-1.5 text-xs text-[#6b7585]"><span class="font-medium text-[#4d5869]"><?= esc($post->program) ?> · Batch <?= esc($post->batch_year) ?></span><span aria-hidden="true">·</span><time datetime="<?= esc($post->created_at, 'attr') ?>" title="<?= esc(date('M j, Y g:i A', strtotime($post->created_at)), 'attr') ?>"><?= esc(time_ago($post->created_at)) ?></time></p>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 <?= $t['chip'] ?>"><?= icon($kinds[$post->kind][1]) ?><?= $kinds[$post->kind][0] ?></span>
                    </header>
                    <div class="px-5 pt-3 pb-4 pl-6">
                        <?php if ($post->kind === 'achievement'): ?><p class="mb-2 inline-flex items-center gap-1.5 text-sm font-semibold text-gold-700"><?= icon('confetti') ?>Congratulations are in order!</p><?php endif ?>
                        <p class="text-[15px] leading-relaxed whitespace-pre-line text-[#1e2735] <?= mb_strlen($post->body) < 120 ? 'sm:text-lg' : '' ?>"><?= esc($post->body) ?></p>
                    </div>
                    <footer class="flex items-center justify-between gap-2 border-t-[1.5px] border-sand bg-[#f8fafc] px-5 py-2 pl-6 text-sm">
                        <a href="<?= site_url('alumni/directory?batch=' . $post->batch_year) ?>" class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1.5 font-semibold text-brand-700 transition hover:bg-brand-50"><?= icon('users') ?>Batch <?= esc($post->batch_year) ?></a>
                        <?php if ($isMine): ?>
                            <form method="post" action="<?= site_url("alumni/community/{$post->id}/delete") ?>"><?= csrf_field() ?><button class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1.5 font-semibold text-[#8a2a24] transition hover:bg-[#f8e7e5]" data-confirm="Delete your post?"><?= icon('trash') ?>Delete</button></form>
                        <?php elseif ($post->i_reported): ?>
                            <span class="inline-flex items-center gap-1.5 px-2 py-1.5 text-xs text-[#6b7585]"><?= icon('flag') ?>Reported</span>
                        <?php else: ?>
                            <form method="post" action="<?= site_url("alumni/community/{$post->id}/report") ?>"><?= csrf_field() ?><input type="hidden" name="reason" value="Inappropriate content"><button class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1.5 font-medium text-[#6b7585] transition hover:bg-white hover:text-[#8a2a24]" data-confirm="Report this post to the Alumni Office?"><?= icon('flag') ?>Report</button></form>
                        <?php endif ?>
                    </footer>
                </article>
            <?php endforeach ?>
        </div>
    </div>
    <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start lg:pt-[5.5rem]">
        <div class="photo photo-shade h-40 overflow-hidden rounded-2xl">
            <img src="<?= campus_img('reunion') ?>" alt="" class="h-40">
            <div class="absolute inset-x-0 bottom-0 z-[1] p-4 text-white"><p class="text-xs text-gold-300">Your batch</p><p class="font-serif text-xl font-semibold"><?= esc($me->program_code) ?> · <?= esc($me->batch_year) ?></p><p class="text-sm text-brand-100"><?= $batchCount ?> classmates on Northbridge</p></div>
        </div>
        <a href="<?= site_url('alumni/directory?batch=' . $me->batch_year . '&program=' . $me->program_id) ?>" class="btn-secondary w-full"><?= icon('users') ?>Find my batchmates</a>
        <div class="card p-4 text-sm">
            <p class="font-semibold text-brand-900">Post types</p>
            <ul class="mt-3 space-y-2">
                <?php foreach ($kinds as $k => [$label, $ic]): ?><li class="flex items-center gap-2"><span class="inline-flex h-7 w-7 items-center justify-center rounded-full ring-1 <?= $tone[$k]['chip'] ?>"><?= icon($ic) ?></span><span class="text-[#4d5869]"><?= $label ?> — <?= $tone[$k]['lead'] ?></span></li><?php endforeach ?>
            </ul>
        </div>
        <div class="panel text-sm"><p class="font-semibold text-brand-900">Community guidelines</p><ul class="mt-2 list-disc space-y-1 pl-5 text-[#4d5869]"><li>Be kind and respectful.</li><li>No spam, fees or selling.</li><li>Keep personal data private.</li></ul></div>
    </aside>
</div>
<?= $this->endSection() ?>
