<?php

declare(strict_types=1);

/** @var array<string, mixed> $season */
/** @var int $sid */
/** @var int $tenant_id */
/** @var array<int, float> $defaultPlacementPoints */
/** @var int $maxPlacementPlace */
/** @var int $defaultCountBest */
/** @var callable $h */

$cupMode = (string) ($season['cup_standings_mode'] ?? 'total_score');
if ($cupMode !== 'placement_points' && $cupMode !== 'total_score') {
    $cupMode = 'total_score';
}
$storedPts = is_array($season['cup_placement_points'] ?? null) ? $season['cup_placement_points'] : [];
$cupCountBest = (int) ($season['cup_standings_count_best'] ?? $defaultCountBest);
if ($cupCountBest < 0) {
    $cupCountBest = 0;
}
if ($cupCountBest > 99) {
    $cupCountBest = 99;
}
$rounds = is_array($season['rounds'] ?? null) ? $season['rounds'] : [];
$existingRoundCount = count($rounds);
$plannedRounds = (int) ($season['cup_planned_rounds'] ?? 0);
if ($plannedRounds < 0) {
    $plannedRounds = 0;
}
if ($plannedRounds > 99) {
    $plannedRounds = 99;
}
$countingRounds = (int) ($season['cup_counting_rounds'] ?? 0);
if ($countingRounds < 0) {
    $countingRounds = 0;
}
if ($countingRounds > 99) {
    $countingRounds = 99;
}
$multiRoundRule = (string) ($season['cup_multi_round_rule'] ?? 'best_placement');
if ($multiRoundRule !== 'first_participation') {
    $multiRoundRule = 'best_placement';
}
$cupCompChoices = is_array($season['cup_competition_choices'] ?? null) ? $season['cup_competition_choices'] : [];
$cupStoredIds = $season['cup_standings_competition_ids'] ?? null;
$seasonLabel = trim((string) ($season['name'] ?? '') . ' ' . (string) ($season['year'] ?? ''));
?>
<div class="cup-panel-modal standings-modal" id="standings-modal-<?= $sid ?>" aria-hidden="true" data-season-id="<?= $sid ?>">
    <div class="cup-panel-modal__backdrop" tabindex="-1"></div>
    <div class="cup-panel-modal__dialog" role="dialog" aria-modal="true">
        <div class="cup-panel-modal__head">
            <div>
                <h3 class="cup-panel-modal__title">Sesongoppsett</h3>
                <p class="cup-panel-modal__lead muted"><?= $h($seasonLabel) ?></p>
            </div>
            <button type="button" class="cup-panel-modal__x" aria-label="Lukk">&times;</button>
        </div>
        <form method="post" action="/cup/oppsett/seasons/<?= $sid ?>/cup-standings" class="cup-standings-form cup-panel-modal__body">
            <input type="hidden" name="tenant_id" value="<?= (int) $tenant_id ?>">
            <input type="hidden" name="cup_standings_count_best" value="<?= $cupCountBest ?>">
            <p class="muted setup-card__hint">Angir runder og regler for sammenlagt i sesongen.</p>

            <h4 class="setup-section-title">Runder</h4>
            <div class="form-group">
                <label for="cup_planned_rounds_<?= $sid ?>">Antall runder i sesongen</label>
                <input type="number" id="cup_planned_rounds_<?= $sid ?>" name="cup_planned_rounds" min="0" max="99" value="<?= $plannedRounds ?>">
                <p class="muted setup-card__hint"><em>Planlagt antall runder for sesongen. 0 = ikke angitt<?= $existingRoundCount > 0 ? ' (opprettet: ' . $existingRoundCount . ')' : '' ?>.</em></p>
            </div>
            <div class="form-group">
                <label for="cup_counting_rounds_<?= $sid ?>">Antall tellende runder</label>
                <input type="number" id="cup_counting_rounds_<?= $sid ?>" name="cup_counting_rounds" min="0" max="99" value="<?= $countingRounds ?>">
                <p class="muted setup-card__hint"><em>0 = alle runder teller. F.eks. 6 = beste seks runder per skytter.</em></p>
            </div>
            <div class="form-group">
                <label for="cup_multi_round_rule_<?= $sid ?>">Resultat ved flere runder</label>
                <select id="cup_multi_round_rule_<?= $sid ?>" name="cup_multi_round_rule">
                    <option value="best_placement"<?= $multiRoundRule === 'best_placement' ? ' selected' : '' ?>>Beste plassering</option>
                    <option value="first_participation"<?= $multiRoundRule === 'first_participation' ? ' selected' : '' ?>>Første deltakelse</option>
                </select>
                <p class="muted setup-card__hint"><em>Hvilket resultat som brukes når en deltaker har skutt flere runder.</em></p>
            </div>

            <h4 class="setup-section-title">Sammenlagtsberegning</h4>
            <div class="form-group">
                <label for="cup_mode_<?= $sid ?>">Modus</label>
                <select id="cup_mode_<?= $sid ?>" name="cup_standings_mode">
                    <option value="placement_points"<?= $cupMode === 'placement_points' ? ' selected' : '' ?>>Poeng etter plassering per stevne</option>
                    <option value="total_score"<?= $cupMode === 'total_score' ? ' selected' : '' ?>>Sum skytepoeng (alle stevner)</option>
                </select>
            </div>
            <div class="cup-points-trigger<?= $cupMode === 'placement_points' ? ' is-visible' : '' ?>">
                <p class="muted setup-card__hint">Definer cup-poeng for plass 1–<?= $maxPlacementPlace ?>.</p>
                <button type="button" class="btn-sm cup-open-points-modal">Åpne tabell for poeng per plassering</button>
            </div>
            <div class="cup-points-modal" aria-hidden="true">
                <div class="cup-points-modal__backdrop" tabindex="-1"></div>
                <div class="cup-points-modal__dialog" role="dialog" aria-modal="true">
                    <div class="cup-points-modal__head">
                        <h4 class="cup-points-modal__title">Poeng per plassering</h4>
                        <button type="button" class="cup-points-modal__x" aria-label="Lukk">&times;</button>
                    </div>
                    <div class="placement-points-grid">
                        <?php for ($pl = 1; $pl <= $maxPlacementPlace; $pl++): ?>
                            <?php
                            $keyHas = array_key_exists($pl, $storedPts) || array_key_exists((string) $pl, $storedPts);
                            $val = $keyHas ? ($storedPts[$pl] ?? $storedPts[(string) $pl]) : null;
                            if (!$keyHas && $cupMode === 'placement_points' && $storedPts === []) {
                                $val = $defaultPlacementPoints[$pl] ?? null;
                            }
                            $dispAttr = $val !== null && $val !== '' ? $h((string) $val) : '';
                            ?>
                            <label class="pp-cell">
                                <span class="pp-pl"><?= $pl ?>.</span>
                                <input type="number" name="placement_points[<?= $pl ?>]" value="<?= $dispAttr ?>" step="0.001" min="0">
                            </label>
                        <?php endfor; ?>
                    </div>
                    <div class="cup-points-modal__foot">
                        <button type="button" class="btn btn-primary cup-points-modal__done">Ferdig</button>
                    </div>
                </div>
            </div>
            <?php if ($cupCompChoices !== []): ?>
            <div class="cup-competitions-block">
                <p class="muted setup-card__hint"><strong>Stevner som teller i cupen</strong>. Alle avkrysset = alle stevner i sesongen.</p>
                <ul class="cup-competition-checklist">
                    <?php foreach ($cupCompChoices as $cc): ?>
                        <?php if (!is_array($cc)) { continue; } ?>
                        <?php
                        $ccid = (int) ($cc['id'] ?? 0);
                        if ($ccid < 1) {
                            continue;
                        }
                        $isInCup = $cupStoredIds === null || (is_array($cupStoredIds) && in_array($ccid, $cupStoredIds, true));
                        ?>
                        <li>
                            <label class="cup-competition-label">
                                <input type="checkbox" name="cup_competition_ids[]" value="<?= $ccid ?>"<?= $isInCup ? ' checked' : '' ?>>
                                <span><?= $h((string) ($cc['name'] ?? 'Stevne')) ?></span>
                                <span class="cup-competition-meta"><?= date('d.m.Y', strtotime((string) ($cc['competition_date'] ?? 'today'))) ?><?= !empty($cc['is_published']) ? '' : ' (upublisert)' ?></span>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php else: ?>
            <p class="muted setup-card__hint">Ingen stevner i sesongen ennå — sammenlagt teller alle publiserte stevner når de opprettes.</p>
            <?php endif; ?>
            <div class="cup-panel-modal__foot">
                <button type="button" class="btn cup-panel-modal__cancel">Avbryt</button>
                <button type="submit" class="btn btn-primary">Lagre oppsett</button>
            </div>
        </form>
    </div>
</div>
