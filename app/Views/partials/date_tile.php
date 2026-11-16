<?php $dark = $dark ?? true; $ts = strtotime($date); ?>
<span class="grid w-14 shrink-0 rounded-xl py-2 text-center leading-tight <?= $dark ? 'bg-brand-800 text-white' : 'bg-brand-50 text-brand-900 ring-1 ring-gold-200' ?>">
    <span class="text-[11px] font-semibold tracking-wide uppercase <?= $dark ? 'text-gold-300' : 'text-gold-700' ?>"><?= date('M', $ts) ?></span>
    <span class="font-serif text-2xl font-semibold"><?= date('j', $ts) ?></span>
</span>
