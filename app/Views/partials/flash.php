<?php
$errors = session('errors');
if ($errors !== null && ! is_array($errors)) {
    $errors = [$errors];
}
?>
<?php if (session('error') !== null): ?>
    <div role="alert" class="mb-5 flex items-start gap-3 rounded-2xl border-[1.5px] border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <i class="ti ti-alert-circle mt-0.5 text-lg" aria-hidden="true"></i><div><?= esc(session('error')) ?></div>
    </div>
<?php elseif (! empty($errors)): ?>
    <div role="alert" class="mb-5 flex items-start gap-3 rounded-2xl border-[1.5px] border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <i class="ti ti-alert-circle mt-0.5 text-lg" aria-hidden="true"></i>
        <div><?php foreach ($errors as $e): ?><p><?= esc($e) ?></p><?php endforeach ?></div>
    </div>
<?php endif ?>
<?php if (session('message') !== null): ?>
    <div role="status" data-flash="success" class="mb-5 flex items-start gap-3 rounded-2xl border-[1.5px] border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <i class="ti ti-circle-check mt-0.5 text-lg" aria-hidden="true"></i><div><?= esc(session('message')) ?></div>
    </div>
<?php endif ?>
