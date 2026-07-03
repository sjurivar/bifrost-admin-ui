<?php

declare(strict_types=1);

/** @var list<array<string, mixed>> $approvals */
/** @var list<array<string, mixed>> $cup_tenants */
/** @var int $tenant_id */
/** @var int $season_id */
/** @var string|null $api_error */

$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="admin-page">
    <header class="admin-page__head">
        <h1>Arrangørsøknader</h1>
        <p class="muted">Godkjenn eller avslå nye arrangører for sesong.</p>
    </header>

    <form method="get" class="filter-bar" style="margin-bottom: 1rem;">
        <label>
            Cup
            <select name="tenant_id">
                <option value="0">Alle</option>
                <?php foreach ($cup_tenants as $t): ?>
                    <option value="<?= (int) ($t['id'] ?? 0) ?>"<?= $tenant_id === (int) ($t['id'] ?? 0) ? ' selected' : '' ?>>
                        <?= $h((string) ($t['name'] ?? '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit" class="btn btn-sm">Filtrer</button>
    </form>

    <?php if ($api_error): ?>
        <p class="flash flash-error"><?= $h($api_error) ?></p>
    <?php elseif ($approvals === []): ?>
        <p class="muted">Ingen ventende søknader.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Arrangør</th>
                    <th>Søker</th>
                    <th>Sesong</th>
                    <th>Sendt</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($approvals as $row): ?>
                    <tr>
                        <td><?= $h((string) ($row['organization_name'] ?? '')) ?></td>
                        <td><?= $h((string) ($row['requester_name'] ?? '')) ?><br><span class="muted"><?= $h((string) ($row['requester_email'] ?? '')) ?></span></td>
                        <td><?= $h((string) ($row['season_name'] ?? '')) ?> (<?= (int) ($row['season_year'] ?? 0) ?>)</td>
                        <td><?= $h((string) ($row['created_at'] ?? '')) ?></td>
                        <td class="actions">
                            <form method="post" action="/platform/organizations/approvals/<?= (int) ($row['id'] ?? 0) ?>/approve" style="display:inline">
                                <button type="submit" class="btn btn-sm btn-primary">Godkjenn</button>
                            </form>
                            <form method="post" action="/platform/organizations/approvals/<?= (int) ($row['id'] ?? 0) ?>/reject" style="display:inline;margin-left:4px">
                                <input type="text" name="rejection_reason" placeholder="Begrunnelse" size="12">
                                <button type="submit" class="btn btn-sm">Avslå</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
