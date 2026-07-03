<?php

declare(strict_types=1);

/** @var int $user_id */
/** @var array<string, mixed>|null $access */
/** @var list<array<string, mixed>> $tenants */
/** @var bool $is_system_admin */
/** @var string|null $access_api_error */
/** @var string $role_action_mode */

$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$userId = (int) $user_id;
$actionMode = (string) ($role_action_mode ?? 'user');
$systemRoles = is_array($access['system_roles'] ?? null) ? $access['system_roles'] : [];
$tenantAccess = is_array($access['tenant_admin_access'] ?? null) ? $access['tenant_admin_access'] : [];
$hasSystemAdmin = false;
foreach ($systemRoles as $row) {
    if (is_array($row) && ($row['role'] ?? '') === 'SystemAdmin') {
        $hasSystemAdmin = true;
        break;
    }
}

$grantSystemAction = $actionMode === 'roles'
    ? '/platform/roles/grant-system'
    : '/platform/users/' . $userId . '/grant-system';
$revokeSystemAction = $actionMode === 'roles'
    ? '/platform/roles/revoke-system'
    : '/platform/users/' . $userId . '/revoke-system';
$grantTenantAction = $actionMode === 'roles'
    ? '/platform/roles/grant-tenant'
    : '/platform/users/' . $userId . '/grant-tenant';
$revokeTenantAction = $actionMode === 'roles'
    ? '/platform/roles/revoke-tenant'
    : '/platform/users/' . $userId . '/revoke-tenant';
?>
<section class="type-section roles-section" id="roles">
    <?php if ($actionMode !== 'roles'): ?>
        <h2 class="type-section-title">Roller og tilganger</h2>
        <p class="muted type-section-lead">
            Systemroller og cup-tilgang (CupAdmin) for denne brukeren.
        </p>
    <?php endif; ?>

    <?php if ($access_api_error): ?>
        <p class="form-error"><?= $h($access_api_error) ?></p>
    <?php endif; ?>

    <h3 class="type-subsection-title">Systemroller</h3>
    <?php if ($systemRoles === []): ?>
        <p class="muted">Ingen systemroller.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Rolle</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($systemRoles as $row): ?>
                <?php if (!is_array($row)) { continue; } ?>
                <tr>
                    <td><strong><?= $h((string) ($row['role'] ?? '')) ?></strong></td>
                    <td>
                        <?php if ($is_system_admin && ($row['role'] ?? '') === 'SystemAdmin'): ?>
                            <form class="inline-form" method="post" action="<?= $h($revokeSystemAction) ?>">
                                <?php if ($actionMode === 'roles'): ?>
                                    <input type="hidden" name="user_id" value="<?= $userId ?>">
                                <?php endif; ?>
                                <button type="submit" class="btn btn-danger">Fjern</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($is_system_admin && !$hasSystemAdmin): ?>
        <form method="post" action="<?= $h($grantSystemAction) ?>" class="toolbar">
            <?php if ($actionMode === 'roles'): ?>
                <input type="hidden" name="user_id" value="<?= $userId ?>">
            <?php endif; ?>
            <button type="submit" class="btn btn-primary">Gi SystemAdmin</button>
        </form>
    <?php endif; ?>

    <h3 class="type-subsection-title">Cup-tilganger (CupAdmin)</h3>
    <?php if ($tenantAccess === []): ?>
        <p class="muted">Ingen cup-tilganger.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Cup</th>
                    <th>Rolle</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tenantAccess as $row): ?>
                <?php if (!is_array($row)) { continue; } ?>
                <tr>
                    <td>
                        <?= $h((string) ($row['tenant_name'] ?? '')) ?>
                        <span class="muted">(<?= $h((string) ($row['tenant_slug'] ?? '')) ?>)</span>
                    </td>
                    <td><?= $h((string) ($row['role'] ?? '')) ?></td>
                    <td>
                        <form class="inline-form" method="post" action="<?= $h($revokeTenantAction) ?>">
                            <?php if ($actionMode === 'roles'): ?>
                                <input type="hidden" name="user_id" value="<?= $userId ?>">
                            <?php endif; ?>
                            <input type="hidden" name="access_id" value="<?= (int) ($row['id'] ?? 0) ?>">
                            <button type="submit" class="btn btn-danger">Fjern</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="domain-form-box">
        <h3 class="domain-form-title">Gi CupAdmin for cup</h3>
        <form method="post" action="<?= $h($grantTenantAction) ?>" class="form-grid">
            <?php if ($actionMode === 'roles'): ?>
                <input type="hidden" name="user_id" value="<?= $userId ?>">
            <?php endif; ?>
            <div>
                <label for="tenant_id-<?= $userId ?>">Cup *</label>
                <select id="tenant_id-<?= $userId ?>" name="tenant_id" required>
                    <option value="">— Velg cup —</option>
                    <?php foreach ($tenants as $tenant): ?>
                        <?php if (!is_array($tenant) || ($tenant['tenant_type'] ?? '') !== 'cup') { continue; } ?>
                        <option value="<?= (int) ($tenant['id'] ?? 0) ?>">
                            <?= $h((string) ($tenant['name'] ?? '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="toolbar">
                <button type="submit" class="btn btn-primary">Gi CupAdmin</button>
            </div>
        </form>
    </div>
</section>
