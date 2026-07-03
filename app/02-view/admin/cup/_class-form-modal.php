<?php

declare(strict_types=1);

/** @var string $cup_base_path */
/** @var callable $h */

$cupBasePath = (string) $cup_base_path;
?>
<div class="cup-panel-modal class-form-modal" id="class-form-modal" aria-hidden="true">
    <div class="cup-panel-modal__backdrop" tabindex="-1"></div>
    <div class="cup-panel-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="class-form-modal-title">
        <div class="cup-panel-modal__head">
            <h3 class="cup-panel-modal__title" id="class-form-modal-title">Opprett klasse</h3>
            <button type="button" class="cup-panel-modal__x" aria-label="Lukk">&times;</button>
        </div>
        <form method="post" id="class-form-modal-form" action="<?= $h($cupBasePath) ?>/classes" class="form-grid cup-panel-modal__body">
            <input type="hidden" name="season_id" id="class_form_season_id" value="">
            <div class="form-group">
                <label for="class_form_code">Kode</label>
                <input type="text" id="class_form_code" name="code" pattern="[a-z0-9_]+" placeholder="apen_voksen" required>
                <p class="muted setup-card__hint"><em>a-z, 0-9 og _</em></p>
            </div>
            <div class="form-group">
                <label for="class_form_name">Navn</label>
                <input type="text" id="class_form_name" name="name" placeholder="Åpen voksen" required>
            </div>
            <div class="form-group">
                <label for="class_form_sort">Rekkefølge</label>
                <input type="number" id="class_form_sort" name="sort_order" min="0" max="999" value="1">
            </div>
            <div class="form-group">
                <label for="class_form_list_mode">Offentlig liste</label>
                <select id="class_form_list_mode" name="public_list_mode">
                    <option value="scoring">Poeng og plassering</option>
                    <option value="roster">Navneliste uten poeng</option>
                </select>
            </div>
            <div class="cup-panel-modal__foot form-actions">
                <button type="button" class="btn cup-panel-modal__cancel">Avbryt</button>
                <button type="submit" class="btn btn-primary" id="class-form-modal-submit">Lagre klasse</button>
            </div>
        </form>
    </div>
</div>
