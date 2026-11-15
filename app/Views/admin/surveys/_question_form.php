<?php $uid = $q ? 'q' . $q->id : 'new'; ?>
<form method="post" action="<?= site_url("admin/surveys/{$survey->id}/questions" . ($q ? "/{$q->id}" : '')) ?>" class="space-y-3" data-qform>
    <?= csrf_field() ?>
    <div>
        <label class="label" for="<?= $uid ?>-text">Question</label>
        <textarea id="<?= $uid ?>-text" name="question_text" rows="2" required maxlength="500" class="input"><?= esc($q->question_text ?? '') ?></textarea>
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="label" for="<?= $uid ?>-type">Answer type</label>
            <select id="<?= $uid ?>-type" name="type" class="input" onchange="this.form.querySelector('[data-options]').hidden = !['single','multiple'].includes(this.value)">
                <?php foreach ($types as $v => $l): ?><option value="<?= $v ?>" <?= ($q->type ?? 'single') === $v ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="label" for="<?= $uid ?>-section">Section</label>
            <input id="<?= $uid ?>-section" name="section" value="<?= esc($q->section ?? '') ?>" maxlength="120" class="input" placeholder="C. Employment data">
        </div>
    </div>
    <div data-options <?= in_array($q->type ?? 'single', ['single', 'multiple'], true) ? '' : 'hidden' ?>>
        <label class="label" for="<?= $uid ?>-options">Options (one per line)</label>
        <textarea id="<?= $uid ?>-options" name="options" rows="4" class="input font-mono text-xs"><?= esc(implode("\n", array_column($q->options ?? [], 'label'))) ?></textarea>
    </div>
    <div>
        <label class="label" for="<?= $uid ?>-help">Help text (optional)</label>
        <input id="<?= $uid ?>-help" name="help_text" value="<?= esc($q->help_text ?? '') ?>" maxlength="255" class="input">
    </div>
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_required" value="0"><input type="checkbox" name="is_required" value="1" class="h-4 w-4 accent-brand-800" <?= ($q->is_required ?? 1) ? 'checked' : '' ?>>Required</label>
        <button class="btn-primary btn-sm"><?= icon('device-floppy') ?><?= $q ? 'Save' : 'Add question' ?></button>
    </div>
</form>
