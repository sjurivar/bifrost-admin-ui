<?php

declare(strict_types=1);

/** @var list<array<string, mixed>> $rows */
/** @var callable(string): string $h */
/** @var string $system_code_label */

?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th><?= $h($system_code_label) ?></th>
            <th>Navn</th>
            <th>Domener</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php if ($rows === []): ?>
        <tr>
            <td colspan="6" class="muted">—</td>
        </tr>
    <?php else: ?>
        <?php foreach ($rows as $tenant): ?>
            <?php if (!is_array($tenant)) { continue; } ?>
            <?php
            $id = (int) ($tenant['id'] ?? 0);
            $status = (string) ($tenant['status'] ?? '');
            $domainCount = (int) ($tenant['domain_count'] ?? 0);
            ?>
            <tr>
                <td><?= $id ?></td>
                <td><code><?= $h((string) ($tenant['slug'] ?? '')) ?></code></td>
                <td><?= $h((string) ($tenant['name'] ?? '')) ?></td>
                <td>
                    <?php if ($domainCount > 0): ?>
                        <?= $domainCount ?>
                    <?php else: ?>
                        <span class="muted">0</span>
                    <?php endif; ?>
                </td>
                <td class="<?= $status === 'active' ? 'status-active' : 'status-inactive' ?>">
                    <?= $status === 'active' ? 'Aktiv' : ($status === 'inactive' ? 'Inaktiv' : $h($status)) ?>
                </td>
                <td>
                    <a href="/platform/tenants/<?= $id ?>/edit">Rediger</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
