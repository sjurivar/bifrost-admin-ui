<?php

declare(strict_types=1);

/**
 * Admin navigation structure for Bifrost Admin (SystemAdmin / CupAdmin).
 * Arrangørportal har egen meny senere.
 */
return [
    'overview' => [
        'id' => 'overview',
        'label' => 'Oversikt',
        'path' => '/',
        'title' => 'Oversikt',
        'description' => 'Dashboard med status for plattform og valgt cup.',
    ],
    'sections' => [
        [
            'id' => 'system-setup',
            'label' => 'Systemoppsett',
            'items' => [
                [
                    'id' => 'platform.cups',
                    'label' => 'Cuper',
                    'path' => '/platform/cuper',
                    'title' => 'Cuper',
                    'description' => 'Administrer cup, domener, systemkode og status.',
                    'tenant_type' => 'cup',
                ],
                [
                    'id' => 'platform.platform',
                    'label' => 'Plattform',
                    'path' => '/platform/plattform',
                    'title' => 'Plattform',
                    'description' => 'Bifrost-plattform, domener og infrastruktur (f.eks. Bifrost Admin).',
                    'tenant_type' => 'platform',
                    'system_admin_only' => true,
                ],
                [
                    'id' => 'cup.experience',
                    'label' => 'Cup Experience',
                    'path' => '/cup/experience',
                    'title' => 'Cup Experience',
                    'description' => 'Managed cup-profil, layout og sponsoroppsett (JSON-config i public-ui).',
                ],
            ],
        ],
        [
            'id' => 'access',
            'label' => 'Brukere og tilgang',
            'items' => [
                [
                    'id' => 'platform.users',
                    'label' => 'Brukere',
                    'path' => '/platform/users',
                    'title' => 'Brukere',
                    'description' => 'Globale Bifrost-kontoer (auth_users) på tvers av cuper.',
                ],
                [
                    'id' => 'platform.roles',
                    'label' => 'Roller og tilganger',
                    'path' => '/platform/roles',
                    'title' => 'Roller og tilganger',
                    'description' => 'SystemAdmin, CupAdmin og andre administrative tilganger.',
                ],
            ],
        ],
        [
            'id' => 'cup',
            'label' => 'Cup-oppsett',
            'items' => [
                [
                    'id' => 'cup.seasons',
                    'label' => 'Cupoppsett',
                    'path' => '/cup/oppsett',
                    'title' => 'Cupoppsett',
                    'description' => 'Velg cup for sesonger, runder, klasser og sammenlagt-regler.',
                ],
            ],
        ],
        [
            'id' => 'organizers',
            'label' => 'Arrangører',
            'items' => [
                [
                    'id' => 'platform.organizations',
                    'label' => 'Arrangører',
                    'path' => '/platform/organizations',
                    'title' => 'Arrangører',
                    'description' => 'Arrangører og skytterlag per cup (organizations — tilsvarer jaktfelt_organizers_v2).',
                ],
                [
                    'id' => 'platform.organizations.approvals',
                    'label' => 'Arrangørsøknader',
                    'path' => '/platform/organizations/approvals',
                    'title' => 'Arrangørsøknader',
                    'description' => 'Godkjenn eller avslå nye arrangører for aktiv sesong.',
                ],
                [
                    'id' => 'events.overview',
                    'label' => 'Stevneoversikt',
                    'path' => '/events/overview',
                    'title' => 'Stevneoversikt',
                    'description' => 'Liste og status for stevner knyttet til arrangører.',
                ],
                [
                    'id' => 'events.setup',
                    'label' => 'Stevneoppsett',
                    'path' => '/events/setup',
                    'title' => 'Stevneoppsett',
                    'description' => 'Konfigurasjon av enkeltstevner (event_competitions).',
                ],
            ],
        ],
        [
            'id' => 'sponsors',
            'label' => 'Sponsorer',
            'items' => [
                [
                    'id' => 'sponsors.packages',
                    'label' => 'Sponsorpakker',
                    'path' => '/sponsors/packages',
                    'title' => 'Sponsorpakker',
                    'description' => 'Pakker og nivåer for sponsing.',
                ],
                [
                    'id' => 'sponsors.agreements',
                    'label' => 'Sponsoravtaler',
                    'path' => '/sponsors/agreements',
                    'title' => 'Sponsoravtaler',
                    'description' => 'Avtaler knyttet til cup eller stevner.',
                ],
                [
                    'id' => 'sponsors.display',
                    'label' => 'Sponsorvisning',
                    'path' => '/sponsors/display',
                    'title' => 'Sponsorvisning',
                    'description' => 'Logo, plassering og visning på nettsider.',
                ],
            ],
        ],
        [
            'id' => 'system',
            'label' => 'System',
            'items' => [
                [
                    'id' => 'system.logs',
                    'label' => 'Logger',
                    'path' => '/system/logs',
                    'title' => 'Logger',
                    'description' => 'System- og audit-logger.',
                ],
                [
                    'id' => 'system.notifications',
                    'label' => 'Varsler',
                    'path' => '/system/notifications',
                    'title' => 'Varsler',
                    'description' => 'E-post og andre varsler (notification_*).',
                ],
                [
                    'id' => 'system.import-export',
                    'label' => 'Import / eksport',
                    'path' => '/system/import-export',
                    'title' => 'Import / eksport',
                    'description' => 'Dataimport og -eksport.',
                ],
                [
                    'id' => 'system.settings',
                    'label' => 'Innstillinger',
                    'path' => '/system/settings',
                    'title' => 'Innstillinger',
                    'description' => 'Plattform- og cup-innstillinger.',
                ],
            ],
        ],
    ],
];
