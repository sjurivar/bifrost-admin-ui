<?php

declare(strict_types=1);

/** @var array<string, mixed> $season */
/** @var int $sid */
/** @var int $tenant_id */
/** @var callable $h */

$rounds = is_array($season['rounds'] ?? null) ? $season['rounds'] : [];
$seasonLabel = trim((string) ($season['name'] ?? '') . ' ' . (string) ($season['year'] ?? ''));
$plannedRounds = (int) ($season['cup_planned_rounds'] ?? 0);
if ($plannedRounds < 0) {
    $plannedRounds = 0;
}
if ($plannedRounds > 99) {
    $plannedRounds = 99;
}

$roundsByNumber = [];
$maxExistingNumber = 0;
foreach ($rounds as $round) {
    if (!is_array($round)) {
        continue;
    }
    $num = (int) ($round['round_number'] ?? 0);
    if ($num < 1) {
        continue;
    }
    $roundsByNumber[$num] = $round;
    $maxExistingNumber = max($maxExistingNumber, $num);
}

$rowCount = $plannedRounds > 0 ? $plannedRounds : max($maxExistingNumber, count($rounds));
$seasonStart = trim((string) ($season['start_date'] ?? ''));
$seasonEnd = trim((string) ($season['end_date'] ?? ''));
$cupBasePath = (string) ($cup_base_path ?? '/cup/oppsett/' . (int) $tenant_id);
?>
<div class="cup-panel-modal rounds-setup-modal" id="rounds-modal-<?= $sid ?>" aria-hidden="true"
     data-season-id="<?= $sid ?>"
     data-season-start="<?= $h($seasonStart) ?>"
     data-season-end="<?= $h($seasonEnd) ?>"
     data-planned-rounds="<?= $plannedRounds ?>">
    <div class="cup-panel-modal__backdrop" tabindex="-1"></div>
    <div class="cup-panel-modal__dialog cup-panel-modal__dialog--wide" role="dialog" aria-modal="true">
        <div class="cup-panel-modal__head cup-panel-modal__head--toolbar">
            <div>
                <h3 class="cup-panel-modal__title">Rundeoppsett</h3>
                <p class="cup-panel-modal__lead muted"><?= $h($seasonLabel) ?></p>
            </div>
            <button type="button" class="cup-panel-modal__x" aria-label="Lukk">&times;</button>
        </div>
        <?php if ($rowCount < 1): ?>
        <div class="cup-panel-modal__body">
            <p class="muted">Angi <strong>antall runder</strong> under <em>Oppsett</em> for sesongen først, så vises radene her.</p>
            <div class="cup-panel-modal__foot">
                <button type="button" class="btn cup-panel-modal__cancel">Lukk</button>
                <button type="button" class="btn btn-primary standings-modal-open" data-season-id="<?= $sid ?>">Gå til oppsett</button>
            </div>
        </div>
        <?php else: ?>
        <form method="post" action="<?= $h($cupBasePath) ?>/seasons/<?= $sid ?>/rounds" class="rounds-setup-form">
            <input type="hidden" name="season_id" value="<?= $sid ?>">
            <div class="cup-panel-modal__body">
                <?php if ($plannedRounds > 0): ?>
                <p class="muted setup-card__hint"><?= $plannedRounds ?> runder ifølge sesongoppsett<?= count($rounds) > 0 ? ' (' . count($rounds) . ' lagret)' : '' ?>.</p>
                <?php endif; ?>
                <table class="rounds-setup-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Navn</th>
                            <th>Start</th>
                            <th>Slutt</th>
                            <th>Frist</th>
                            <th>Aktiv</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php for ($n = 1; $n <= $rowCount; $n++): ?>
                        <?php
                        $existing = $roundsByNumber[$n] ?? null;
                        $rid = is_array($existing) ? (int) ($existing['id'] ?? 0) : 0;
                        $name = is_array($existing) ? trim((string) ($existing['name'] ?? '')) : '';
                        if ($name === '') {
                            $name = 'Runde ' . $n;
                        }
                        $startDate = is_array($existing) ? trim((string) ($existing['start_date'] ?? '')) : '';
                        $endDate = is_array($existing) ? trim((string) ($existing['end_date'] ?? '')) : '';
                        $deadline = is_array($existing) ? trim((string) ($existing['result_deadline'] ?? '')) : '';
                        $isActive = !is_array($existing) || !empty($existing['is_active']);
                        $compCount = is_array($existing)
                            ? count(is_array($existing['competitions'] ?? null) ? $existing['competitions'] : [])
                            : 0;
                        ?>
                        <tr class="round-setup-row" data-round-index="<?= $n ?>">
                            <td class="round-setup-row__nr">
                                <input type="hidden" name="rounds[<?= $n ?>][id]" value="<?= $rid > 0 ? $rid : '' ?>">
                                <input type="hidden" name="rounds[<?= $n ?>][round_number]" value="<?= $n ?>">
                                <strong><?= $n ?></strong>
                                <?php if ($compCount > 0): ?>
                                <span class="round-setup-row__comps muted" title="Stevner i runden"><?= $compCount ?> st.</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="text" class="round-name" name="rounds[<?= $n ?>][name]"
                                       value="<?= $h($name) ?>" required>
                            </td>
                            <td>
                                <input type="date" class="round-start" name="rounds[<?= $n ?>][start_date]"
                                       value="<?= $h($startDate) ?>" required>
                            </td>
                            <td>
                                <input type="date" class="round-end" name="rounds[<?= $n ?>][end_date]"
                                       value="<?= $h($endDate) ?>" required>
                            </td>
                            <td>
                                <input type="date" class="round-deadline" name="rounds[<?= $n ?>][result_deadline]"
                                       value="<?= $h($deadline) ?>" required>
                            </td>
                            <td class="round-setup-row__active">
                                <label>
                                    <input type="checkbox" name="rounds[<?= $n ?>][is_active]" value="1"
                                        <?= $isActive ? ' checked' : '' ?>>
                                </label>
                            </td>
                        </tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </div>
            <div class="cup-panel-modal__foot">
                <button type="button" class="btn cup-panel-modal__cancel">Avbryt</button>
                <button type="submit" class="btn btn-primary">Lagre runder</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
