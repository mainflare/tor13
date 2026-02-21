<?php

return [
    'actions' => [
        'attach' => [
            'single' => [
                'label' => 'Attacher',
            ],
            'multiple' => [
                'label' => 'Attacher la sélection',
            ],
        ],

        'cancel' => [
            'label' => 'Annuler',
        ],

        'create' => [
            'single' => [
                'label' => 'Nouveau',
                'modal' => [
                    'heading' => 'Créer :label',
                    'actions' => [
                        'create' => [
                            'label' => 'Créer',
                        ],
                        'create_another' => [
                            'label' => 'Créer et en ajouter un autre',
                        ],
                    ],
                ],
            ],
        ],

        'delete' => [
            'single' => [
                'label' => 'Supprimer',
                'modal' => [
                    'heading' => 'Supprimer :label',
                    'actions' => [
                        'delete' => [
                            'label' => 'Supprimer',
                        ],
                    ],
                ],
            ],
            'multiple' => [
                'label' => 'Supprimer la sélection',
                'modal' => [
                    'heading' => 'Supprimer la sélection de :label',
                    'actions' => [
                        'delete' => [
                            'label' => 'Supprimer',
                        ],
                    ],
                ],
            ],
        ],

        'detach' => [
            'single' => [
                'label' => 'Détacher',
            ],
            'multiple' => [
                'label' => 'Détacher la sélection',
            ],
        ],

        'edit' => [
            'single' => [
                'label' => 'Modifier',
                'modal' => [
                    'heading' => 'Modifier :label',
                    'actions' => [
                        'save' => [
                            'label' => 'Enregistrer les modifications',
                        ],
                    ],
                ],
            ],
        ],

        'view' => [
            'single' => [
                'label' => 'Voir',
            ],
        ],
    ],

    'empty' => [
        'heading' => 'Aucun :model',
        'description' => 'Créez un :model pour commencer.',
    ],

    'fields' => [
        'bulk_select_page' => [
            'label' => 'Sélectionner / désélectionner tous les éléments pour les actions groupées.',
        ],
        'bulk_select_record' => [
            'label' => 'Sélectionner / désélectionner l’élément :key pour les actions groupées.',
        ],
        'search' => [
            'label' => 'Rechercher',
            'placeholder' => 'Rechercher',
            'indicator' => 'Recherche',
        ],
    ],

    'summary' => [
        'heading' => 'Résumé',
        'subheadings' => [
            'all' => 'Tous les :label',
            'group' => ':group',
            'page' => 'Cette page',
        ],
        'summarizers' => [
            'average' => [
                'label' => 'Moyenne',
            ],
            'count' => [
                'label' => 'Nombre',
            ],
            'sum' => [
                'label' => 'Somme',
            ],
        ],
    ],
];
