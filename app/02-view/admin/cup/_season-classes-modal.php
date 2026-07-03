<?php

declare(strict_types=1);

/** @var array<string, mixed> $season */
/** @var int $sid */
/** @var callable $h */

$classes = is_array($season['classes'] ?? null) ? $season['classes'] : [];
$seasonLabel = trim((string) ($season['name'] ?? '') . ' ' . (string) ($season['year'] ?? ''));
$nextSortOrder = 1;
foreach ($classes as $class) {
    if (!is_array($class)) {
        continue;
    }
    $nextSortOrder = max($nextSortOrder, (int) ($class['sort_order'] ?? 0) + 1);
}
?>
<div class="cup-panel-modal classes-overview-modal" id="classes-modal-<?= $sid ?>" aria-hidden="true"
     data-season-id="<?= $sid ?>" data-next-sort="<?= $nextSortOrder ?>">
    <div class="cup-panel-modal__backdrop" tabindex="-1"></div>
    <div class="cup-panel-modal__dialog" role="dialog" aria-modal="true">
        <div class="cup-panel-modal__head cup-panel-modal__head--toolbar">
            <div>
                <h3 class="cup-panel-modal__title">Klasser</h3>
                <p class="cup-panel-modal__lead muted"><?= $h($seasonLabel) ?></p>
            </div>
            <div class="cup-panel-modal__head-actions">
                <button type="button" class="btn btn-primary btn-sm class-form-open"
                        data-mode="create" data-season-id="<?= $sid ?>"
                        data-next-sort="<?= $nextSortOrder ?>">Opprett klasse</button>
                <button type="button" class="cup-panel-modal__x" aria-label="Lukk">&times;</button>
            </div>
        </div>
        <div class="cup-panel-modal__body">
            <p class="muted setup-card__hint">Deltakerklasser som gjelder for denne sesongen.</p>
            <?php if ($classes !== []): ?>
            <table class="rounds-table">
                <thead>
                    <tr>
                        <th>Rekkefølge</th>
                        <th>Kode</th>
                        <th>Navn</th>
                        <th>Offentlig liste</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($classes as $class): ?>
                    <?php if (!is_array($class)) { continue; } ?>
                    <?php
                    $cid = (int) ($class['id'] ?? 0);
                    $listMode = (string) ($class['public_list_mode'] ?? 'scoring');
                    ?>
                    <tr>
                        <td><?= (int) ($class['sort_order'] ?? 0) ?></td>
                        <td><code><?= $h((string) ($class['code'] ?? '')) ?></code></td>
                        <td><?= $h((string) ($class['name'] ?? '')) ?></td>
                        <td><?= $listMode === 'roster' ? 'Navneliste' : 'Poeng/plassering' ?></td>
                        <td>
                            <button type="button" class="btn btn-sm class-form-open" data-mode="edit"
                                    data-season-id="<?= $sid ?>"
                                    data-class-id="<?= $cid ?>"
                                    data-code="<?= $h((string) ($class['code'] ?? '')) ?>"
                                    data-name="<?= $h((string) ($class['name'] ?? '')) ?>"
                                    data-sort-order="<?= (int) ($class['sort_order'] ?? 0) ?>"
                                    data-public-list-mode="<?= $h($listMode) ?>">
                                Rediger
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="muted">Ingen klasser for denne sesongen ennå.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
