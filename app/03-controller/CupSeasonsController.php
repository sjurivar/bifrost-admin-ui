<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\BackendApiClient;
use App\Support\AdminView;
use App\Support\Response;
use App\Support\Session;

final class CupSeasonsController
{
    public function indexLegacy(): array
    {
        return Response::redirect('/cup/oppsett');
    }

    public function index(): array
    {
        $client = new BackendApiClient();
        $cups = $this->accessibleCups(Session::getAuth());

        foreach ($cups as $i => $cup) {
            if (!is_array($cup)) {
                continue;
            }
            $tenantId = (int) ($cup['id'] ?? 0);
            $seasonCount = 0;
            $activeSeasonLabel = null;
            if ($tenantId > 0) {
                $seasonsResult = $client->adminSeasons($tenantId);
                if ($seasonsResult['ok'] && is_array($seasonsResult['data']['seasons'] ?? null)) {
                    $seasons = $seasonsResult['data']['seasons'];
                    $seasonCount = count($seasons);
                    foreach ($seasons as $season) {
                        if (is_array($season) && !empty($season['is_active'])) {
                            $activeSeasonLabel = trim((string) ($season['name'] ?? '') . ' ' . (string) ($season['year'] ?? ''));
                            break;
                        }
                    }
                }
            }
            $cups[$i]['season_count'] = $seasonCount;
            $cups[$i]['active_season_label'] = $activeSeasonLabel;
        }

        return AdminView::renderContent('cup.seasons', 'admin/cup/cup-setup-index', [
            'cups' => $cups,
            'api_error' => null,
        ]);
    }

    public function show(int $tenantId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        Session::setSelectedTenantId($tenantId);

        $client = new BackendApiClient();
        $tenantResult = $client->adminTenant($tenantId);
        $tenant = $tenantResult['ok'] ? ($tenantResult['data']['tenant'] ?? []) : [];
        $result = $client->adminSeasons($tenantId);

        return AdminView::renderContent('cup.seasons', 'admin/cup/seasons-list', [
            'tenant' => is_array($tenant) ? $tenant : [],
            'seasons' => $result['ok'] ? ($result['data']['seasons'] ?? []) : [],
            'tenant_id' => $tenantId,
            'api_error' => $result['ok'] ? null : ($result['error'] ?? 'Kunne ikke hente sesonger'),
            'open_season_id' => (int) ($_GET['season'] ?? 0),
        ]);
    }

    public function createSeason(int $tenantId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $body = [
            'tenant_id' => $tenantId,
            'name' => trim((string) ($_POST['name'] ?? '')),
            'year' => (int) ($_POST['year'] ?? 0),
            'start_date' => trim((string) ($_POST['start_date'] ?? '')) ?: null,
            'end_date' => trim((string) ($_POST['end_date'] ?? '')) ?: null,
            'is_active' => isset($_POST['is_active']),
        ];

        $client = new BackendApiClient();
        $result = $client->createAdminSeason($body);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok']
                ? 'Sesong «' . $body['name'] . '» er opprettet'
                : ($result['error'] ?? 'Kunne ikke opprette sesong'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId));
    }

    public function createRoundFromPost(int $tenantId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $seasonId = (int) ($_POST['season_id'] ?? 0);
        if ($seasonId <= 0) {
            Session::setFlash('error', 'Velg sesong for runden');

            return Response::redirect($this->cupUrl($tenantId));
        }

        return $this->createRound($tenantId, $seasonId);
    }

    public function saveSeasonRounds(int $tenantId, int $seasonId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        if ($seasonId <= 0) {
            Session::setFlash('error', 'Ugyldig sesong');

            return Response::redirect($this->cupUrl($tenantId));
        }

        $posted = $_POST['rounds'] ?? [];
        if (!is_array($posted)) {
            Session::setFlash('error', 'Ingen runder å lagre');

            return Response::redirect($this->cupUrl($tenantId, $seasonId));
        }

        $client = new BackendApiClient();
        $saved = 0;
        $errors = [];

        foreach ($posted as $round) {
            if (!is_array($round)) {
                continue;
            }

            $roundId = (int) ($round['id'] ?? 0);
            $roundNumber = (int) ($round['round_number'] ?? 0);
            $name = trim((string) ($round['name'] ?? ''));
            if ($name === '' && $roundNumber > 0) {
                $name = 'Runde ' . $roundNumber;
            }

            $body = [
                'round_number' => $roundNumber > 0 ? $roundNumber : 1,
                'name' => $name,
                'start_date' => trim((string) ($round['start_date'] ?? '')),
                'end_date' => trim((string) ($round['end_date'] ?? '')),
                'result_deadline' => trim((string) ($round['result_deadline'] ?? '')),
                'is_active' => isset($round['is_active']),
            ];

            if ($roundId > 0) {
                $result = $client->updateAdminRound($roundId, $body);
            } else {
                if ($body['start_date'] === '' || $body['end_date'] === '' || $body['result_deadline'] === '') {
                    continue;
                }
                $result = $client->createAdminSeasonRound($seasonId, $body);
            }

            if ($result['ok']) {
                $saved++;
                continue;
            }

            $label = $roundNumber > 0 ? 'Runde ' . $roundNumber : 'Runde';
            $errors[] = $label . ': ' . ($result['error'] ?? 'Kunne ikke lagre');
        }

        if ($errors !== []) {
            Session::setFlash('error', 'Noen runder ble ikke lagret', $errors);
        } elseif ($saved > 0) {
            Session::setFlash('success', $saved === 1 ? '1 runde lagret' : $saved . ' runder lagret');
        } else {
            Session::setFlash('error', 'Ingen runder ble lagret — fyll ut datoer for minst én runde');
        }

        return Response::redirect($this->cupUrl($tenantId, $seasonId));
    }

    public function createRound(int $tenantId, int $seasonId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $body = [
            'round_number' => (int) ($_POST['round_number'] ?? 1),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'start_date' => trim((string) ($_POST['start_date'] ?? '')),
            'end_date' => trim((string) ($_POST['end_date'] ?? '')),
            'result_deadline' => trim((string) ($_POST['result_deadline'] ?? '')),
            'is_active' => isset($_POST['is_active']),
        ];

        $client = new BackendApiClient();
        $result = $client->createAdminSeasonRound($seasonId, $body);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok']
                ? 'Runde «' . $body['name'] . '» er opprettet'
                : ($result['error'] ?? 'Kunne ikke opprette runde'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId, $seasonId));
    }

    public function updateRoundFromPost(int $tenantId, int $roundId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $seasonId = (int) ($_POST['season_id'] ?? 0);
        $body = [
            'round_number' => (int) ($_POST['round_number'] ?? 1),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'start_date' => trim((string) ($_POST['start_date'] ?? '')),
            'end_date' => trim((string) ($_POST['end_date'] ?? '')),
            'result_deadline' => trim((string) ($_POST['result_deadline'] ?? '')),
            'is_active' => isset($_POST['is_active']),
        ];

        $client = new BackendApiClient();
        $result = $client->updateAdminRound($roundId, $body);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok'] ? 'Runde lagret' : ($result['error'] ?? 'Kunne ikke lagre runde'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId, $seasonId > 0 ? $seasonId : null));
    }

    public function updateCupStandings(int $seasonId): array
    {
        $tenantId = (int) ($_POST['tenant_id'] ?? 0);
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $placementPoints = $_POST['placement_points'] ?? [];
        if (!is_array($placementPoints)) {
            $placementPoints = [];
        }

        $compIds = $_POST['cup_competition_ids'] ?? [];
        if (!is_array($compIds)) {
            $compIds = [];
        }

        $body = [
            'cup_standings_mode' => (string) ($_POST['cup_standings_mode'] ?? 'total_score'),
            'cup_standings_count_best' => (int) ($_POST['cup_standings_count_best'] ?? 6),
            'cup_planned_rounds' => (int) ($_POST['cup_planned_rounds'] ?? 0),
            'cup_counting_rounds' => (int) ($_POST['cup_counting_rounds'] ?? 0),
            'cup_multi_round_rule' => (string) ($_POST['cup_multi_round_rule'] ?? 'best_placement'),
            'placement_points' => $placementPoints,
            'cup_competition_ids' => array_map('intval', $compIds),
        ];

        $client = new BackendApiClient();
        $result = $client->updateAdminSeasonCupStandings($seasonId, $body);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok'] ? 'Sesongoppsett lagret' : ($result['error'] ?? 'Kunne ikke lagre'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId, $seasonId));
    }

    public function updateOrganizerMode(int $tenantId, int $seasonId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $mode = (string) ($_POST['organizer_registration_mode'] ?? 'auto');
        if (!in_array($mode, ['auto', 'approval_required'], true)) {
            $mode = 'auto';
        }

        $client = new BackendApiClient();
        $result = $client->updateAdminSeason($seasonId, [
            'organizer_registration_mode' => $mode,
        ]);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok'] ? 'Arrangørregistrering oppdatert' : ($result['error'] ?? 'Kunne ikke lagre'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId, $seasonId));
    }

    public function createClassFromPost(int $tenantId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $seasonId = (int) ($_POST['season_id'] ?? 0);
        if ($seasonId <= 0) {
            Session::setFlash('error', 'Velg sesong for klassen');

            return Response::redirect($this->cupUrl($tenantId));
        }

        $body = [
            'code' => trim((string) ($_POST['code'] ?? '')),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'public_list_mode' => (string) ($_POST['public_list_mode'] ?? 'scoring'),
        ];

        $client = new BackendApiClient();
        $result = $client->createAdminSeasonClass($seasonId, $body);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok'] ? 'Klasse opprettet' : ($result['error'] ?? 'Kunne ikke opprette klasse'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId, $seasonId, 'classes'));
    }

    public function updateClassFromPost(int $tenantId, int $classId): array
    {
        if ($redirect = $this->requireCupAccess($tenantId)) {
            return $redirect;
        }

        $seasonId = (int) ($_POST['season_id'] ?? 0);
        $body = [
            'code' => trim((string) ($_POST['code'] ?? '')),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'public_list_mode' => (string) ($_POST['public_list_mode'] ?? 'scoring'),
        ];

        $client = new BackendApiClient();
        $result = $client->updateAdminClass($classId, $body);
        Session::setFlash(
            $result['ok'] ? 'success' : 'error',
            $result['ok'] ? 'Klasse lagret' : ($result['error'] ?? 'Kunne ikke lagre klasse'),
            $result['errors'] ?? []
        );

        return Response::redirect($this->cupUrl($tenantId, $seasonId > 0 ? $seasonId : null, 'classes'));
    }

    private function cupUrl(int $tenantId, ?int $seasonId = null, ?string $open = null): string
    {
        $url = '/cup/oppsett/' . $tenantId;
        $query = [];
        if ($seasonId !== null && $seasonId > 0) {
            $query['season'] = (string) $seasonId;
        }
        if ($open !== null && $open !== '') {
            $query['open'] = $open;
        }
        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        return $url;
    }

    /** @return array{status: int, headers: array<string, string>, body: string}|null */
    private function requireCupAccess(int $tenantId): ?array
    {
        if ($tenantId <= 0) {
            Session::setFlash('error', 'Ugyldig cup');

            return Response::redirect('/cup/oppsett');
        }

        foreach ($this->accessibleCups(Session::getAuth()) as $cup) {
            if (is_array($cup) && (int) ($cup['id'] ?? 0) === $tenantId) {
                return null;
            }
        }

        Session::setFlash('error', 'Du har ikke tilgang til denne cupen');

        return Response::redirect('/cup/oppsett');
    }

    /**
     * @param array<string, mixed>|null $user
     * @return list<array<string, mixed>>
     */
    private function accessibleCups(?array $user): array
    {
        $client = new BackendApiClient();
        $tenantsResult = $client->adminTenants();
        if (!$tenantsResult['ok']) {
            return [];
        }

        $cupTenants = array_values(array_filter(
            $tenantsResult['data']['tenants'] ?? [],
            static fn ($t): bool => is_array($t) && ($t['tenant_type'] ?? '') === 'cup'
        ));

        if ($user === null) {
            return [];
        }

        if (AdminView::isSystemAdmin($user)) {
            return $cupTenants;
        }

        $allowedIds = [];
        foreach ($user['tenant_admin_access'] ?? [] as $access) {
            if (!is_array($access)) {
                continue;
            }
            if (($access['role'] ?? '') === 'CupAdmin') {
                $allowedIds[] = (int) ($access['tenant_id'] ?? 0);
            }
        }
        $allowedIds = array_values(array_unique(array_filter($allowedIds, static fn (int $id): bool => $id > 0)));

        return array_values(array_filter(
            $cupTenants,
            static fn (array $t): bool => in_array((int) ($t['id'] ?? 0), $allowedIds, true)
        ));
    }
}
