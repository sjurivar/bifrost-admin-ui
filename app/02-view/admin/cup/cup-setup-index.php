<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $page */
/** @var list<array<string, mixed>> $cups */
/** @var string|null $api_error */
/** @var array{type: string, message: string, errors: array<string, string>}|null $flash */

$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$cups = is_array($cups ?? null) ? $cups : [];
?>
<?php include __DIR__ . '/../_flash.php'; ?>

<h1><?= $h((string) ($page['title'] ?? 'Cupoppsett')) ?></h1>
<p class="lead"><?= $h((string) ($page['description'] ?? '')) ?></p>

<?php include __DIR__ . '/docs/seasons.php'; ?>

<?php if ($api_error): ?>
    <p class="form-error"><?= $h($api_error) ?></p>
<?php elseif ($cups === []): ?>
    <p class="muted">Ingen cuper tilgjengelig for din bruker.</p>
<?php else: ?>
    <div class="cup-setup-grid" aria-label="Cuper">
        <?php foreach ($cups as $cup): ?>
            <?php if (!is_array($cup)) { continue; } ?>
            <?php
            $id = (int) ($cup['id'] ?? 0);
            $status = (string) ($cup['status'] ?? '');
            $seasonCount = (int) ($cup['season_count'] ?? 0);
            $activeSeason = isset($cup['active_season_label']) && is_string($cup['active_season_label'])
                ? trim($cup['active_season_label'])
                : '';
            ?>
            <a class="cup-setup-card" href="/cup/oppsett/<?= $id ?>">
                <div class="cup-setup-card__head">
                    <h2 class="cup-setup-card__title"><?= $h((string) ($cup['name'] ?? '')) ?></h2>
                    <span class="cup-setup-card__code"><code><?= $h((string) ($cup['slug'] ?? '')) ?></code></span>
                </div>
                <dl class="cup-setup-card__meta">
                    <div>
                        <dt>Sesonger</dt>
                        <dd><?= $seasonCount ?></dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd class="<?= $status === 'active' ? 'status-active' : 'status-inactive' ?>">
                            <?= $status === 'active' ? 'Aktiv' : ($status === 'inactive' ? 'Inaktiv' : $h($status)) ?>
                        </dd>
                    </div>
                </dl>
                <?php if ($activeSeason !== ''): ?>
                    <p class="cup-setup-card__active muted">Aktiv sesong: <?= $h($activeSeason) ?></p>
                <?php else: ?>
                    <p class="cup-setup-card__active muted">Ingen aktiv sesong</p>
                <?php endif; ?>
                <span class="cup-setup-card__cta">Åpne cupoppsett →</span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
.cup-setup-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
    margin-top: 1.25rem;
}
.cup-setup-card {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 18px 20px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: var(--card);
    color: inherit;
    text-decoration: none;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.cup-setup-card:hover {
    border-color: var(--accent);
    box-shadow: 0 4px 16px rgba(44, 85, 48, 0.1);
}
.cup-setup-card__head { display: flex; flex-direction: column; gap: 4px; }
.cup-setup-card__title { margin: 0; font-size: 1.15rem; }
.cup-setup-card__code { font-size: 0.88rem; color: var(--muted); }
.cup-setup-card__meta {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 16px;
    margin: 0;
}
.cup-setup-card__meta dt {
    margin: 0;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: var(--muted);
}
.cup-setup-card__meta dd { margin: 2px 0 0; font-weight: 600; }
.cup-setup-card__active { margin: 0; font-size: 0.9rem; }
.cup-setup-card__cta {
    margin-top: auto;
    font-weight: 600;
    color: var(--accent);
    font-size: 0.92rem;
}
</style>
