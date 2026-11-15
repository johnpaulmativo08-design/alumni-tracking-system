<?php
$errors = session('errors');
if ($errors !== null && ! is_array($errors)) {
    $errors = [$errors];
}
?>
<?php if (session('error') !== null): ?>
    <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= esc(session('error')) ?></div>
<?php elseif (! empty($errors)): ?>
    <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <?php foreach ($errors as $e): ?><p><?= esc($e) ?></p><?php endforeach ?>
    </div>
<?php endif ?>
<?php if (session('message') !== null): ?>
    <div role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><?= esc(session('message')) ?></div>
<?php endif ?>
