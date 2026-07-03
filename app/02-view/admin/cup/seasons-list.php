<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $page */
/** @var array<string, mixed> $tenant */
/** @var list<array<string, mixed>> $seasons */
/** @var int $tenant_id */
/** @var string|null $api_error */
/** @var int $open_season_id */

$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$seasons = is_array($seasons ?? null) ? $seasons : [];
$openSeasonId = (int) ($open_season_id ?? 0);
$openPanel = trim((string) ($_GET['open'] ?? ''));
$tenantId = (int) ($tenant_id ?? 0);
$tenantData = is_array($tenant ?? null) ? $tenant : [];
$cupBasePath = '/cup/oppsett/' . $tenantId;
$defaultPlacementPoints = [
    1 => 25.0, 2 => 18.0, 3 => 15.0, 4 => 12.0, 5 => 10.0,
    6 => 8.0, 7 => 6.0, 8 => 4.0, 9 => 2.0, 10 => 1.0,
];
$maxPlacementPlace = 25;
$defaultCountBest = 6;
?>
<?php include __DIR__ . '/../_flash.php'; ?>

<p class="breadcrumb muted">
    <a href="/cup/oppsett">Cupoppsett</a>
    ·
    <?= $h((string) ($tenantData['name'] ?? 'Cup')) ?>
</p>

<h1><?= $h((string) ($tenantData['name'] ?? 'Cupoppsett')) ?></h1>
<p class="lead">
    Sesonger, runder og sammenlagt for
    <code><?= $h((string) ($tenantData['slug'] ?? '')) ?></code>
</p>

<?php include __DIR__ . '/docs/seasons.php'; ?>

<?php if ($api_error): ?>
    <p class="form-error"><?= $h($api_error) ?></p>
<?php else: ?>

<div class="toolbar season-list-toolbar">
    <a class="btn" href="/cup/oppsett">← Alle cuper</a>
    <?php if ($seasons !== []): ?>
        <button type="button" class="btn btn-primary season-modal-open">+ Ny sesong</button>
    <?php endif; ?>
</div>

<?php if ($seasons === []): ?>
    <p class="muted cup-intro">Ingen sesonger registrert ennå.</p>
    <div class="toolbar">
        <button type="button" class="btn btn-primary season-modal-open">Opprett første sesong</button>
    </div>
<?php else: ?>

<div class="season-list" aria-label="Sesonger">
    <?php foreach ($seasons as $season): ?>
        <?php if (!is_array($season)) { continue; } ?>
        <?php
        $sid = (int) ($season['id'] ?? 0);
        include __DIR__ . '/_season-list-item.php';
        ?>
    <?php endforeach; ?>
</div>

<?php foreach ($seasons as $season): ?>
    <?php if (!is_array($season)) { continue; } ?>
    <?php
    $sid = (int) ($season['id'] ?? 0);
    $cup_base_path = $cupBasePath;
    include __DIR__ . '/_season-standings-modal.php';
    include __DIR__ . '/_season-classes-modal.php';
    include __DIR__ . '/_season-rounds-modal.php';
    ?>
<?php endforeach; ?>

<?php endif; ?>

<?php
$cup_base_path = $cupBasePath;
include __DIR__ . '/_season-create-modal.php';
if ($seasons !== []) {
    include __DIR__ . '/_class-form-modal.php';
}
?>

<?php endif; ?>

<style>
.cup-intro { margin-bottom: 1.25rem; }
.season-list-toolbar { justify-content: space-between; }
.season-list { display: flex; flex-direction: column; gap: 10px; margin-top: 1rem; }
.season-list-item {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 14px 18px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: var(--card);
}
.season-list-item__title { margin: 0; font-size: 1.1rem; }
.season-list-item__year { color: var(--muted); font-weight: 500; }
.season-list-item__meta { margin: 4px 0 0; font-size: 0.92rem; }
.season-list-item__aside {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
    flex-shrink: 0;
}
.season-list-item__actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
.cup-panel-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10050;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.cup-panel-modal.is-open { display: flex; }
.cup-panel-modal__backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.45); cursor: pointer; }
.cup-panel-modal__dialog {
    position: relative;
    background: #fff;
    border-radius: 10px;
    max-width: 820px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    padding: 18px 20px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.2);
    z-index: 1;
}
.cup-panel-modal__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}
.cup-panel-modal__head--toolbar { align-items: center; }
.cup-panel-modal__head-actions { display: flex; align-items: center; gap: 8px; }
.cup-panel-modal__title { margin: 0; font-size: 1.05rem; }
.cup-panel-modal__lead { margin: 4px 0 0; font-size: 0.9rem; }
.cup-panel-modal__body { margin-bottom: 4px; }
.cup-panel-modal__foot {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid var(--line);
}
.cup-panel-modal__x { border: none; background: transparent; font-size: 1.5rem; cursor: pointer; color: var(--muted); line-height: 1; }
.season-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10050;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.season-modal.is-open { display: flex; }
.season-modal__backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.45); cursor: pointer; }
.season-modal__dialog {
    position: relative;
    background: #fff;
    border-radius: 10px;
    max-width: 720px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    padding: 18px 20px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.2);
    z-index: 1;
}
.season-modal__head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
.season-modal__title { margin: 0; font-size: 1.05rem; }
.season-modal__x { border: none; background: transparent; font-size: 1.5rem; cursor: pointer; color: var(--muted); }
.season-modal__foot { display: flex; gap: 8px; justify-content: flex-end; width: 100%; margin-top: 8px; }
.badge { background: #e9ecef; padding: 2px 8px; border-radius: 4px; font-size: 0.85em; }
.badge-active { background: var(--ok); color: #fff; }
.cup-panel-modal__dialog--wide { max-width: 960px; }
.rounds-setup-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.rounds-setup-table th, .rounds-setup-table td { padding: 6px 8px; text-align: left; border-bottom: 1px solid var(--line); vertical-align: middle; }
.rounds-setup-table th { font-weight: 600; background: #f8f9fa; font-size: 0.88rem; }
.rounds-setup-table input[type="text"],
.rounds-setup-table input[type="date"] { width: 100%; min-width: 0; padding: 6px 8px; border: 1px solid var(--line); border-radius: 4px; font-size: 0.9rem; }
.rounds-setup-table input[type="date"] { min-width: 9.5rem; }
.round-setup-row__nr { white-space: nowrap; width: 3rem; }
.round-setup-row__comps { display: block; font-size: 0.75rem; }
.round-setup-row__active { text-align: center; width: 3rem; }
.rounds-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.rounds-table th, .rounds-table td { padding: 8px 12px; text-align: left; border-bottom: 1px solid var(--line); }
.rounds-table th { font-weight: 600; background: #f8f9fa; }
.form-grid { display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end; }
.form-group { display: flex; flex-direction: column; gap: 4px; min-width: 140px; }
.form-group label { font-weight: 500; font-size: 0.9rem; }
.form-group input, .form-group select { padding: 8px 12px; border: 1px solid var(--line); border-radius: 4px; }
.form-check { justify-content: flex-end; padding-bottom: 8px; }
.form-actions { width: 100%; }
.setup-card__hint { font-size: 0.88rem; margin: 4px 0 0; }
.setup-section-title { margin: 20px 0 10px; font-size: 0.95rem; font-weight: 600; }
.setup-section-title:first-of-type { margin-top: 8px; }
.cup-competitions-block { margin: 16px 0 0; }
.cup-points-trigger { display: none; margin-bottom: 14px; }
.cup-points-trigger.is-visible { display: block; }
.btn-sm { padding: 8px 16px; font-size: 0.9rem; border: 1px solid var(--accent); background: #fff; color: var(--accent); border-radius: 4px; cursor: pointer; }
.cup-points-modal { display: none; position: fixed; inset: 0; z-index: 10060; align-items: center; justify-content: center; padding: 16px; }
.cup-points-modal.is-open { display: flex; }
.cup-points-modal__backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.45); cursor: pointer; }
.cup-points-modal__dialog { position: relative; background: #fff; border-radius: 10px; max-width: 640px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 18px 20px; box-shadow: 0 12px 40px rgba(0,0,0,0.2); z-index: 1; }
.cup-points-modal__head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 8px; }
.cup-points-modal__title { margin: 0; font-size: 1.05rem; }
.cup-points-modal__x { border: none; background: transparent; font-size: 1.5rem; cursor: pointer; color: var(--muted); }
.placement-points-grid { display: flex; flex-wrap: wrap; gap: 8px 12px; margin-bottom: 12px; }
.pp-cell { display: flex; flex-direction: column; gap: 2px; font-size: 0.85rem; }
.pp-cell input { width: 4.5rem; padding: 6px 8px; border: 1px solid var(--line); border-radius: 4px; }
.cup-competition-checklist { list-style: none; margin: 0; padding: 8px 12px; max-height: 280px; overflow-y: auto; border: 1px solid var(--line); border-radius: 6px; background: #fafafa; }
.cup-competition-checklist li { margin: 6px 0; }
.cup-competition-label { display: flex; flex-wrap: wrap; gap: 8px 12px; cursor: pointer; font-weight: normal; }
.cup-competition-meta { font-size: 0.85rem; color: var(--muted); }
@media (max-width: 700px) {
    .season-list-item { flex-direction: column; }
    .season-list-item__aside { align-items: flex-start; width: 100%; }
    .season-list-item__actions { justify-content: flex-start; }
}
</style>

<script>
(function() {
    var cupBasePath = <?= json_encode($cupBasePath, JSON_THROW_ON_ERROR) ?>;
    var openSeasonId = <?= (int) $openSeasonId ?>;
    var openPanel = <?= json_encode($openPanel, JSON_THROW_ON_ERROR) ?>;

    function lockBody() {
        var openCount = document.querySelectorAll('.cup-panel-modal.is-open, .season-modal.is-open, .cup-points-modal.is-open').length;
        document.body.style.overflow = openCount > 0 ? 'hidden' : '';
    }

    function openPanelModal(modal) {
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        lockBody();
    }
    function closePanelModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        lockBody();
    }

    document.querySelectorAll('.standings-modal-open').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var sid = btn.getAttribute('data-season-id');
            openPanelModal(document.getElementById('standings-modal-' + sid));
        });
    });
    document.querySelectorAll('.rounds-modal-open').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var sid = btn.getAttribute('data-season-id');
            var modal = document.getElementById('rounds-modal-' + sid);
            if (modal) {
                initRoundsSetupForm(modal);
            }
            openPanelModal(modal);
        });
    });

    function addDaysIso(isoDate, days) {
        if (!isoDate) return '';
        var parts = isoDate.split('-');
        if (parts.length !== 3) return '';
        var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        d.setDate(d.getDate() + days);
        var m = String(d.getMonth() + 1).padStart(2, '0');
        var day = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + m + '-' + day;
    }

    function initRoundsSetupForm(modal) {
        if (!modal) {
            return;
        }

        var seasonStart = modal.getAttribute('data-season-start') || '';
        var seasonEnd = modal.getAttribute('data-season-end') || '';
        var rows = modal.querySelectorAll('.round-setup-row');
        if (!rows.length) {
            return;
        }

        rows.forEach(function(row, idx) {
            var startInput = row.querySelector('.round-start');
            var endInput = row.querySelector('.round-end');
            var deadlineInput = row.querySelector('.round-deadline');
            if (!startInput || !endInput || !deadlineInput) {
                return;
            }

            if (idx === 0 && seasonStart && !startInput.value) {
                startInput.value = seasonStart;
            }
            if (idx === rows.length - 1 && seasonEnd && !endInput.value) {
                endInput.value = seasonEnd;
                if (!deadlineInput.value) {
                    deadlineInput.value = seasonEnd;
                }
            }

            if (endInput.dataset.roundEndBound !== '1') {
                endInput.dataset.roundEndBound = '1';
                endInput.dataset.prevEnd = endInput.value || '';

                function syncEndMin() {
                    if (startInput.value) {
                        endInput.min = startInput.value;
                    } else {
                        endInput.removeAttribute('min');
                    }
                }
                syncEndMin();
                startInput.addEventListener('change', syncEndMin);

                function primeEndPickerMonth() {
                    if (endInput.value || !startInput.value) {
                        return;
                    }
                    endInput.dataset.pickerProbe = startInput.value;
                    endInput.value = startInput.value;
                }
                endInput.addEventListener('focus', primeEndPickerMonth);
                endInput.addEventListener('click', primeEndPickerMonth);
                endInput.addEventListener('change', function() {
                    endInput.dataset.pickerCommitted = '1';
                    delete endInput.dataset.pickerProbe;

                    var prev = endInput.dataset.prevEnd || '';
                    var cur = endInput.value || '';
                    if (cur && (!deadlineInput.value || (prev && deadlineInput.value === prev))) {
                        deadlineInput.value = cur;
                    }
                    if (prev === '' && cur !== '' && idx < rows.length - 1) {
                        var nextRow = rows[idx + 1];
                        var nextStart = nextRow ? nextRow.querySelector('.round-start') : null;
                        if (nextStart && !nextStart.value) {
                            nextStart.value = addDaysIso(cur, 1);
                        }
                    }
                    endInput.dataset.prevEnd = cur;
                });
                endInput.addEventListener('blur', function() {
                    if (endInput.dataset.pickerCommitted === '1') {
                        delete endInput.dataset.pickerCommitted;
                        return;
                    }
                    if (endInput.dataset.pickerProbe && endInput.value === endInput.dataset.pickerProbe) {
                        endInput.value = '';
                    }
                    delete endInput.dataset.pickerProbe;
                });
            }
        });
    }

    document.querySelectorAll('.rounds-setup-modal').forEach(function(modal) {
        initRoundsSetupForm(modal);
    });
    document.querySelectorAll('.classes-modal-open').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var sid = btn.getAttribute('data-season-id');
            openPanelModal(document.getElementById('classes-modal-' + sid));
        });
    });

    document.querySelectorAll('.cup-panel-modal').forEach(function(modal) {
        modal.querySelector('.cup-panel-modal__backdrop')?.addEventListener('click', function() { closePanelModal(modal); });
        modal.querySelector('.cup-panel-modal__x')?.addEventListener('click', function() { closePanelModal(modal); });
        modal.querySelectorAll('.cup-panel-modal__cancel').forEach(function(btn) {
            btn.addEventListener('click', function() { closePanelModal(modal); });
        });
    });

    var classFormModal = document.getElementById('class-form-modal');
    var classForm = document.getElementById('class-form-modal-form');
    if (classFormModal && classForm) {
        var classTitle = document.getElementById('class-form-modal-title');
        var classSubmit = document.getElementById('class-form-modal-submit');
        var classSeasonInput = document.getElementById('class_form_season_id');
        var classCodeInput = document.getElementById('class_form_code');
        var classCreateAction = cupBasePath + '/classes';
        var classEditActionBase = cupBasePath + '/classes/';

        function openClassForm(btn) {
            var mode = btn.getAttribute('data-mode') || 'create';
            var seasonId = btn.getAttribute('data-season-id') || '';
            if (classSeasonInput) classSeasonInput.value = seasonId;
            if (mode === 'edit') {
                if (classTitle) classTitle.textContent = 'Rediger klasse';
                if (classSubmit) classSubmit.textContent = 'Lagre klasse';
                classForm.action = classEditActionBase + (btn.getAttribute('data-class-id') || '') + '/edit';
                if (classCodeInput) classCodeInput.readOnly = true;
                classForm.querySelector('#class_form_code').value = btn.getAttribute('data-code') || '';
                classForm.querySelector('#class_form_name').value = btn.getAttribute('data-name') || '';
                classForm.querySelector('#class_form_sort').value = btn.getAttribute('data-sort-order') || '0';
                classForm.querySelector('#class_form_list_mode').value = btn.getAttribute('data-public-list-mode') || 'scoring';
            } else {
                if (classTitle) classTitle.textContent = 'Opprett klasse';
                if (classSubmit) classSubmit.textContent = 'Opprett klasse';
                classForm.action = classCreateAction;
                if (classCodeInput) classCodeInput.readOnly = false;
                classForm.querySelector('#class_form_code').value = '';
                classForm.querySelector('#class_form_name').value = '';
                classForm.querySelector('#class_form_sort').value = btn.getAttribute('data-next-sort') || '1';
                classForm.querySelector('#class_form_list_mode').value = 'scoring';
            }
            openPanelModal(classFormModal);
        }

        document.querySelectorAll('.class-form-open').forEach(function(btn) {
            btn.addEventListener('click', function() { openClassForm(btn); });
        });
    }

    function bodyLockPoints() {
        var n = document.querySelectorAll('.cup-points-modal.is-open').length;
        document.body.style.overflow = n > 0 ? 'hidden' : (document.querySelectorAll('.cup-panel-modal.is-open, .season-modal.is-open').length > 0 ? 'hidden' : '');
    }
    document.addEventListener('keydown', function(ev) {
        if (ev.key !== 'Escape') return;
        var pointsOpen = document.querySelector('.cup-points-modal.is-open');
        if (pointsOpen) {
            pointsOpen.classList.remove('is-open');
            pointsOpen.setAttribute('aria-hidden', 'true');
            bodyLockPoints();
            return;
        }
        var panelOpen = document.querySelector('.cup-panel-modal.is-open');
        if (panelOpen) closePanelModal(panelOpen);
    });

    document.querySelectorAll('.cup-standings-form').forEach(function(form) {
        var select = form.querySelector('select[name="cup_standings_mode"]');
        var trigger = form.querySelector('.cup-points-trigger');
        var modal = form.querySelector('.cup-points-modal');
        if (!select || !trigger || !modal) return;
        var openBtn = form.querySelector('.cup-open-points-modal');
        var closeBtn = modal.querySelector('.cup-points-modal__done');
        var xBtn = modal.querySelector('.cup-points-modal__x');
        var backdrop = modal.querySelector('.cup-points-modal__backdrop');
        function syncTrigger() {
            trigger.classList.toggle('is-visible', select.value === 'placement_points');
            if (select.value !== 'placement_points') closePointsModal();
        }
        function openPointsModal() {
            if (select.value !== 'placement_points') return;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            bodyLockPoints();
        }
        function closePointsModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            bodyLockPoints();
        }
        select.addEventListener('change', syncTrigger);
        syncTrigger();
        if (openBtn) openBtn.addEventListener('click', openPointsModal);
        if (closeBtn) closeBtn.addEventListener('click', closePointsModal);
        if (xBtn) xBtn.addEventListener('click', closePointsModal);
        if (backdrop) backdrop.addEventListener('click', closePointsModal);
    });

    if (openSeasonId > 0 && (openPanel === 'standings' || openPanel === 'rounds' || openPanel === 'classes')) {
        var autoModal = document.getElementById(openPanel + '-modal-' + openSeasonId);
        if (autoModal) {
            if (openPanel === 'rounds') {
                initRoundsSetupForm(autoModal);
            }
            openPanelModal(autoModal);
        }
    }
})();
</script>
