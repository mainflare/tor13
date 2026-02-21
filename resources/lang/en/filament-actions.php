<?php

return [
    'actions' => [
        'attach' => [
            'single' => [
                'label' => 'Attach',
            ],
            'multiple' => [
                'label' => 'Attach selected',
            ],
        ],

        'cancel' => [
            'label' => 'Cancel',
        ],

        'create' => [
            'single' => [
                'label' => 'New',
                'modal' => [
                    'heading' => 'Create :label',
                    'actions' => [
                        'create' => [
                            'label' => 'Create',
                        ],
                        'create_another' => [
                            'label' => 'Create & create another',
                        ],
                    ],
                ],
            ],
        ],

        'delete' => [
            'single' => [
                'label' => 'Delete',
                'modal' => [
                    'heading' => 'Delete :label',
                    'actions' => [
                        'delete' => [
                            'label' => 'Delete',
                        ],
                    ],
                ],
            ],
            'multiple' => [
                'label' => 'Delete selected',
                'modal' => [
                    'heading' => 'Delete selected :label',
                    'actions' => [
                        'delete' => [
                            'label' => 'Delete',
                        ],
                    ],
                ],
            ],
        ],

        'detach' => [
            'single' => [
                'label' => 'Detach',
            ],
            'multiple' => [
                'label' => 'Detach selected',
            ],
        ],

        'edit' => [
            'single' => [
                'label' => 'Edit',
                'modal' => [
                    'heading' => 'Edit :label',
                    'actions' => [
                        'save' => [
                            'label' => 'Save changes',
                        ],
                    ],
                ],
            ],
        ],

        'view' => [
            'single' => [
                'label' => 'View',
            ],
        ],
    ],

    'empty' => [
        'heading' => 'No :model',
        'description' => 'Create a :model to get started.',
    ],

    'fields' => [
        'bulk_select_page' => [
            'label' => 'Select/deselect all items for bulk actions.',
        ],
        'bulk_select_record' => [
            'label' => 'Select/deselect item :key for bulk actions.',
        ],
        'search' => [
            'label' => 'Search',
            'placeholder' => 'Search',
            'indicator' => 'Search',
        ],
    ],

    'summary' => [
        'heading' => 'Summary',
        'subheadings' => [
            'all' => 'All :label',
            'group' => ':group',
            'page' => 'This page',
        ],
        'summarizers' => [
            'average' => [
                'label' => 'Average',
            ],
            'count' => [
                'label' => 'Count',
            ],
            'sum' => [
                'label' => 'Sum',
            ],
        ],
    ],
];
