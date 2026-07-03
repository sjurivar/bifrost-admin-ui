<?php

declare(strict_types=1);

/** @var string $cup_base_path */
/** @var callable $h */

$cupBasePath = (string) $cup_base_path;
?>
<div class="cup-panel-modal round-form-modal" id="round-form-modal" aria-hidden="true">
    <div class="cup-panel-modal__backdrop" tabindex="-1"></div>
    <div class="cup-panel-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="round-form-modal-title">
        <div class="cup-panel-modal__head">
            <h3 class="cup-panel-modal__title" id="round-form-modal-title">Opprett runde</h3>
            <button type="button" class="cup-panel-modal__x" aria-label="Lukk">&times;</button>
        </div>
        <form method="post" id="round-form-modal-form" action="<?= $h($cupBasePath) ?>/rounds" class="form-grid cup-panel-modal__body">
            <input type="hidden" name="season_id" id="round_form_season_id" value="">
            <div class="form-group">
                <label for="round_form_number">Runde-nr</label>
                <input type="number" id="round_form_number" name="round_number" min="1" max="99" value="1" required>
            </div>
            <div class="form-group">
                <label for="round_form_name">Navn</label>
                <input type="text" id="round_form_name" name="name" placeholder="Runde 1" required>
            </div>
            <div class="form-group">
                <label for="round_form_start">Start</label>
                <input type="date" id="round_form_start" name="start_date" required>
            </div>
            <div class="form-group">
                <label for="round_form_end">Slutt</label>
                <input type="date" id="round_form_end" name="end_date" required>
            </div>
            <div class="form-group">
                <label for="round_form_deadline">Frist resultater</label>
                <input type="date" id="round_form_deadline" name="result_deadline" required>
            </div>
            <div class="form-group form-check">
                <label><input type="checkbox" id="round_form_active" name="is_active" value="1" checked> Aktiv</label>
            </div>
            <div class="cup-panel-modal__foot form-actions">
                <button type="button" class="btn cup-panel-modal__cancel">Avbryt</button>
                <button type="submit" class="btn btn-primary" id="round-form-modal-submit">Lagre runde</button>
            </div>
        </form>
    </div>
</div>
