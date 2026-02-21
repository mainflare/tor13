<?php

return [
    'components' => [
        'pagination' => [
            'label' => 'Navigation de pagination',
            'overview' => 'Affichage de :first à :last sur :total résultats',
            'fields' => [
                'records_per_page' => [
                    'label' => 'par page',
                    'options' => [
                        'all' => 'Tous',
                    ],
                ],
            ],
            'actions' => [
                'go_to_page' => [
                    'label' => 'Aller à la page :page',
                ],
                'next' => [
                    'label' => 'Suivant',
                ],
                'previous' => [
                    'label' => 'Précédent',
                ],
            ],
        ],
    ],

    'fields' => [
        'search_field' => [
            'placeholder' => 'Rechercher',
        ],
    ],

    'filters' => [
        'actions' => [
            'remove' => [
                'label' => 'Supprimer le filtre',
            ],
            'remove_all' => [
                'label' => 'Supprimer tous les filtres',
                'tooltip' => 'Supprimer tous les filtres',
            ],
            'reset' => [
                'label' => 'Réinitialiser',
            ],
        ],

        'heading' => 'Filtres',

        'indicator' => 'Filtres actifs',

        'multi_select' => [
            'placeholder' => 'Tous',
        ],

        'select' => [
            'placeholder' => 'Tous',
        ],

        'trashed' => [
            'label' => 'Enregistrements supprimés',
            'only_trashed' => 'Uniquement supprimés',
            'with_trashed' => 'Avec les supprimés',
            'without_trashed' => 'Sans les supprimés',
        ],
    ],
];
