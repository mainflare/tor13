<?php

return [
    'actions' => [
        'attach' => [
            'single' => [
                'label' => 'إرفاق',
            ],
            'multiple' => [
                'label' => 'إرفاق محدد',
            ],
        ],

        'cancel' => [
            'label' => 'إلغاء',
        ],

        'create' => [
            'single' => [
                'label' => 'إنشاء جديد',
                'modal' => [
                    'heading' => 'إنشاء :label',
                    'actions' => [
                        'create' => [
                            'label' => 'إنشاء',
                        ],
                        'create_another' => [
                            'label' => 'إنشاء وإضافة آخر',
                        ],
                    ],
                ],
            ],
        ],

        'delete' => [
            'single' => [
                'label' => 'حذف',
                'modal' => [
                    'heading' => 'حذف :label',
                    'actions' => [
                        'delete' => [
                            'label' => 'حذف',
                        ],
                    ],
                ],
            ],
            'multiple' => [
                'label' => 'حذف المحدد',
                'modal' => [
                    'heading' => 'حذف :label المحدد',
                    'actions' => [
                        'delete' => [
                            'label' => 'حذف',
                        ],
                    ],
                ],
            ],
        ],

        'detach' => [
            'single' => [
                'label' => 'إلغاء الربط',
            ],
            'multiple' => [
                'label' => 'إلغاء ربط المحدد',
            ],
        ],

        'edit' => [
            'single' => [
                'label' => 'تعديل',
                'modal' => [
                    'heading' => 'تعديل :label',
                    'actions' => [
                        'save' => [
                            'label' => 'حفظ التغييرات',
                        ],
                    ],
                ],
            ],
        ],

        'view' => [
            'single' => [
                'label' => 'عرض',
            ],
        ],
    ],

    'empty' => [
        'heading' => 'لا يوجد أي :model',
        'description' => 'أنشئ :model للبدء.',
    ],

    'fields' => [
        'bulk_select_page' => [
            'label' => 'تحديد/إلغاء تحديد جميع العناصر للإجراءات المجمعة.',
        ],
        'bulk_select_record' => [
            'label' => 'تحديد/إلغاء تحديد العنصر :key للإجراءات المجمعة.',
        ],
        'search' => [
            'label' => 'بحث',
            'placeholder' => 'بحث',
            'indicator' => 'بحث',
        ],
    ],

    'summary' => [
        'heading' => 'ملخص',
        'subheadings' => [
            'all' => 'جميع :label',
            'group' => ':group',
            'page' => 'هذه الصفحة',
        ],
        'summarizers' => [
            'average' => [
                'label' => 'المتوسط',
            ],
            'count' => [
                'label' => 'العدد',
            ],
            'sum' => [
                'label' => 'المجموع',
            ],
        ],
    ],
];
