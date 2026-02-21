<?php

return [
    'components' => [
        'pagination' => [
            'label' => 'التنقل بين الصفحات',
            'overview' => 'عرض :first إلى :last من :total نتيجة',
            'fields' => [
                'records_per_page' => [
                    'label' => 'لكل صفحة',
                    'options' => [
                        'all' => 'الكل',
                    ],
                ],
            ],
            'actions' => [
                'go_to_page' => [
                    'label' => 'اذهب إلى الصفحة :page',
                ],
                'next' => [
                    'label' => 'التالي',
                ],
                'previous' => [
                    'label' => 'السابق',
                ],
            ],
        ],
    ],

    'fields' => [
        'search_field' => [
            'placeholder' => 'بحث',
        ],
    ],

    'filters' => [
        'actions' => [
            'remove' => [
                'label' => 'إزالة المرشح',
            ],
            'remove_all' => [
                'label' => 'إزالة جميع المرشحات',
                'tooltip' => 'إزالة جميع المرشحات',
            ],
            'reset' => [
                'label' => 'إعادة تعيين',
            ],
        ],

        'heading' => 'المرشحات',

        'indicator' => 'المرشحات النشطة',

        'multi_select' => [
            'placeholder' => 'الكل',
        ],

        'select' => [
            'placeholder' => 'الكل',
        ],

        'trashed' => [
            'label' => 'السجلات المحذوفة',
            'only_trashed' => 'المحذوفة فقط',
            'with_trashed' => 'مع المحذوفة',
            'without_trashed' => 'بدون المحذوفة',
        ],
    ],
];
