<?php

declare(strict_types=1);

/** @var array<string, mixed> $season */
/** @var int $sid */
/** @var callable $h */

$rounds = is_array($season['rounds'] ?? null) ? $season['rounds'] : [];
$roundCount = count($rounds);
$classes = is_array($season['classes'] ?? null) ? $season['classes'] : [];
$classCount = count($classes);
$compCount = 0;
foreach ($rounds as $r) {
    if (is_array($r)) {
        $compCount += count(is_array($r['competitions'] ?? null) ? $r['competitions'] : []);
    }
}
?>
<article class="season-list-item" id="season-<?= $sid ?>">
    <div class="season-list-item__main">
        <h2 class="season-list-item__title">
            <?= $h((string) ($season['name'] ?? '')) ?>
            <span class="season-list-item__year"><?= (int) ($season['year'] ?? 0) ?></span>
        </h2>
        <p class="season-list-item__meta muted">
            <?php if (!empty($season['start_date']) || !empty($season['end_date'])): ?>
                <?= !empty($season['start_date']) ? date('d.m.Y', strtotime((string) $season['start_date'])) : '–' ?>
                –
                <?= !empty($season['end_date']) ? date('d.m.Y', strtotime((string) $season['end_date'])) : '–' ?>
                ·
            <?php endif; ?>
            <?= $roundCount ?> runde<?= $roundCount !== 1 ? 'r' : '' ?>
            ·
            <?= $classCount ?> klasse<?= $classCount !== 1 ? 'r' : '' ?>
            ·
            <?= $compCount ?> stevne<?= $compCount !== 1 ? 'r' : '' ?>
        </p>
    </div>
    <div class="season-list-item__aside">
        <?php if (!empty($season['is_active'])): ?>
            <span class="badge badge-active">Aktiv sesong</span>
        <?php endif; ?>
        <form method="post" action="<?= $h($cupBasePath ?? ($cup_base_path ?? '')) ?>/seasons/<?= $sid ?>/organizer-mode" class="season-organizer-mode" style="margin-top:8px">
            <label class="muted" style="font-size:0.85rem">Arrangørregistrering:
                <select name="organizer_registration_mode">
                    <option value="auto"<?= (($season['organizer_registration_mode'] ?? 'auto') === 'auto') ? ' selected' : '' ?>>Automatisk</option>
                    <option value="approval_required"<?= (($season['organizer_registration_mode'] ?? '') === 'approval_required') ? ' selected' : '' ?>>Krever godkjenning</option>
                </select>
            </label>
            <button type="submit" class="btn btn-sm">Lagre</button>
        </form>
        <div class="season-list-item__actions">
            <button type="button" class="btn btn-sm standings-modal-open" data-season-id="<?= $sid ?>">Oppsett</button>
            <button type="button" class="btn btn-sm classes-modal-open" data-season-id="<?= $sid ?>">Klasser</button>
            <button type="button" class="btn btn-sm rounds-modal-open" data-season-id="<?= $sid ?>">Runder</button>
        </div>
    </div>
</article>
