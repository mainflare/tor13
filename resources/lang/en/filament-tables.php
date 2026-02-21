<?php

return [
    'components' => [
        'pagination' => [
            'label' => 'Pagination Navigation',
            'overview' => 'Showing :first to :last of :total results',
            'fields' => [
                'records_per_page' => [
                    'label' => 'per page',
                    'options' => [
                        'all' => 'All',
                    ],
                ],
            ],
            'actions' => [
                'go_to_page' => [
                    'label' => 'Go to page :page',
                ],
                'next' => [
                    'label' => 'Next',
                ],
                'previous' => [
                    'label' => 'Previous',
                ],
            ],
        ],
    ],

    'fields' => [
        'search_field' => [
            'placeholder' => 'Search',
        ],
    ],

    'filters' => [
        'actions' => [
            'remove' => [
                'label' => 'Remove filter',
            ],
            'remove_all' => [
                'label' => 'Remove all filters',
                'tooltip' => 'Remove all filters',
            ],
            'reset' => [
                'label' => 'Reset',
            ],
        ],

        'heading' => 'Filters',

        'indicator' => 'Active filters',

        'multi_select' => [
            'placeholder' => 'All',
        ],

        'select' => [
            'placeholder' => 'All',
        ],

        'trashed' => [
            'label' => 'Deleted records',
            'only_trashed' => 'Only deleted',
            'with_trashed' => 'With deleted',
            'without_trashed' => 'Without deleted',
        ],
    ],
];
