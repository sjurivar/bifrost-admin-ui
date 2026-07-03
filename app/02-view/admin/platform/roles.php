<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $page */
/** @var list<array<string, mixed>> $users */
/** @var string $search */
/** @var array<string, mixed>|null $selected_user */
/** @var list<array<string, mixed>> $roles */
/** @var array<string, array<string, mixed>> $role_assignments */
/** @var int $assignment_inline_limit */
/** @var list<array<string, mixed>> $tenants */
/** @var int $selected_user_id */
/** @var array<string, mixed>|null $access */
/** @var bool $is_system_admin */
/** @var string|null $api_error */
/** @var array{type: string, message: string, errors: array<string, string>}|null $flash */

$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$search = (string) ($search ?? '');
$selectedUser = is_array($selected_user ?? null) ? $selected_user : null;
$roleAssignments = is_array($role_assignments ?? null) ? $role_assignments : [];
$assignmentInlineLimit = (int) ($assignment_inline_limit ?? 5);
?>
<?php include __DIR__ . '/../_flash.php'; ?>

<h1><?= $h((string) ($page['title'] ?? 'Roller og tilganger')) ?></h1>
<p class="lead"><?= $h((string) ($page['description'] ?? '')) ?></p>

<?php if ($api_error): ?>
    <p class="form-error"><?= $h($api_error) ?></p>
<?php endif; ?>

<h2>Velg bruker</h2>
<p class="muted">Søk etter bruker for å tildele eller fjerne roller og cup-tilgang.</p>

<?php
$form_action = '/platform/roles';
$preserve_query = $selected_user_id > 0 ? ['user_id' => $selected_user_id] : [];
include __DIR__ . '/_user-search-form.php';
?>

<?php
$mode = 'pick';
$pick_base_url = '/platform/roles';
include __DIR__ . '/_user-search-results.php';
?>

<?php if ($selected_user_id > 0): ?>
    <section class="selected-user-panel">
        <?php if ($selectedUser === null): ?>
            <p class="form-error">Fant ikke bruker #<?= $selected_user_id ?>.</p>
        <?php else: ?>
            <div class="selected-user-header">
                <h2>
                    <?= $h((string) ($selectedUser['name'] ?? '')) ?>
                    <span class="muted">&lt;<?= $h((string) ($selectedUser['email'] ?? '')) ?>&gt;</span>
                </h2>
                <div class="toolbar">
                    <a class="btn btn-primary" href="/platform/users/<?= $selected_user_id ?>/edit#roles">Rediger bruker</a>
                    <a class="btn" href="/platform/roles">Bytt bruker</a>
                </div>
            </div>

            <?php
            $user_id = $selected_user_id;
            $role_action_mode = 'roles';
            include __DIR__ . '/_user-roles-section.php';
            ?>
        <?php endif; ?>
    </section>
<?php endif; ?>

<h2>Rolleoversikt</h2>
<table>
    <thead><tr><th>Rolle</th><th>Område</th><th>Brukere</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($roles as $role): ?>
        <?php if (!is_array($role)) { continue; } ?>
        <?php
        $roleName = (string) ($role['role'] ?? '');
        $assignmentSummary = $roleAssignments[$roleName] ?? [];
        $tenantScoped = $roleName === 'CupAdmin';
        ?>
        <tr>
            <td><?= $h($roleName) ?></td>
            <td><?= $h((string) ($role['scope'] ?? '')) ?></td>
            <td class="role-users-cell">
                <?php
                $assignment_summary = $assignmentSummary;
                $role = $roleName;
                $inline_limit = $assignmentInlineLimit;
                $tenant_scoped = $tenantScoped;
                include __DIR__ . '/_role-assignments-users.php';
                ?>
            </td>
            <td>
                <?php if (($role['status'] ?? '') === 'planned'): ?>
                    <span class="muted">Planlagt (organization_*)</span>
                <?php elseif (!empty($role['grantable'])): ?>
                    Kan tildeles
                <?php else: ?>
                    <span class="muted">Kun SystemAdmin kan tildele</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p class="muted">Participant er ikke adminrolle (event_participant_profiles).</p>
