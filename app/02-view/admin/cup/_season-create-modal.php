<?php

declare(strict_types=1);

/** @var string $cup_base_path */
/** @var callable $h */

$cupBasePath = (string) $cup_base_path;
?>
<div class="season-modal" id="season-modal" aria-hidden="true">
    <div class="season-modal__backdrop" tabindex="-1"></div>
    <div class="season-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="season-modal-title">
        <div class="season-modal__head">
            <h3 class="season-modal__title" id="season-modal-title">Opprett sesong</h3>
            <button type="button" class="season-modal__x" aria-label="Lukk">&times;</button>
        </div>
        <form method="post" action="<?= $h($cupBasePath) ?>/seasons" class="form-grid season-modal__form">
            <div class="form-group">
                <label for="season_modal_name">Navn *</label>
                <input type="text" id="season_modal_name" name="name" required placeholder="f.eks. Jaktfeltkarusell 2026">
            </div>
            <div class="form-group">
                <label for="season_modal_year">År *</label>
                <input type="number" id="season_modal_year" name="year" min="2024" max="2050" value="<?= (int) date('Y') ?>" required>
            </div>
            <div class="form-group">
                <label for="season_modal_start">Startdato</label>
                <input type="date" id="season_modal_start" name="start_date">
            </div>
            <div class="form-group">
                <label for="season_modal_end">Sluttdato</label>
                <input type="date" id="season_modal_end" name="end_date">
            </div>
            <div class="form-group form-check">
                <label><input type="checkbox" name="is_active" value="1"> Aktiv sesong</label>
            </div>
            <div class="season-modal__foot form-actions">
                <button type="button" class="btn season-modal__cancel">Avbryt</button>
                <button type="submit" class="btn btn-primary">Opprett sesong</button>
            </div>
        </form>
    </div>
</div>

<script>
(function() {
    var modal = document.getElementById('season-modal');
    if (!modal) return;

    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        var nameInput = modal.querySelector('#season_modal_name');
        if (nameInput) nameInput.focus();
    }
    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.season-modal-open').forEach(function(btn) {
        btn.addEventListener('click', openModal);
    });
    modal.querySelector('.season-modal__backdrop')?.addEventListener('click', closeModal);
    modal.querySelector('.season-modal__x')?.addEventListener('click', closeModal);
    modal.querySelector('.season-modal__cancel')?.addEventListener('click', closeModal);
    document.addEventListener('keydown', function(ev) {
        if (ev.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
})();
</script>
