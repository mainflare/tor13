<?php

namespace Database\Seeders;

use App\Models\TourCategory;
use App\Models\TourCategoryTranslation;
use Illuminate\Database\Seeder;

class TourCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'parent_id' => null,
                'position' => 1,
                'translations' => [
                    'en' => [
                        'name' => 'Cultural Tours',
                        'slug' => 'cultural-tours',
                        'description' => 'Immerse yourself in local cultures, traditions, and historical sites.',
                    ],
                    'ar' => [
                        'name' => 'الجولات الثقافية',
                        'slug' => 'جولات-ثقافية',
                        'description' => 'انغمس في الثقافات المحلية والتقاليد والمواقع التاريخية.',
                    ],
                ],
                'children' => [
                    [
                        'position' => 1,
                        'translations' => [
                            'en' => [
                                'name' => 'Archaeological Tours',
                                'slug' => 'archaeological-tours',
                                'description' => 'Explore ancient ruins, archaeological sites, and historical monuments.',
                            ],
                            'ar' => [
                                'name' => 'الجولات الأثرية',
                                'slug' => 'جولات-اثرية',
                                'description' => 'استكشف الآثار القديمة والمواقع الأثرية والمعالم التاريخية.',
                            ],
                        ],
                    ],
                    [
                        'position' => 2,
                        'translations' => [
                            'en' => [
                                'name' => 'Heritage Tours',
                                'slug' => 'heritage-tours',
                                'description' => 'Discover UNESCO World Heritage sites and cultural landmarks.',
                            ],
                            'ar' => [
                                'name' => 'جولات التراث',
                                'slug' => 'جولات-التراث',
                                'description' => 'اكتشف مواقع التراث العالمي لليونسكو والمعالم الثقافية.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'parent_id' => null,
                'position' => 2,
                'translations' => [
                    'en' => [
                        'name' => 'Adventure Tours',
                        'slug' => 'adventure-tours',
                        'description' => 'Thrilling outdoor activities and adventure experiences.',
                    ],
                    'ar' => [
                        'name' => 'جولات المغامرة',
                        'slug' => 'جولات-المغامرة',
                        'description' => 'أنشطة خارجية مثيرة وتجارب مغامرة.',
                    ],
                ],
                'children' => [
                    [
                        'position' => 3,
                        'translations' => [
                            'en' => [
                                'name' => 'Desert Safari',
                                'slug' => 'desert-safari',
                                'description' => 'Experience the thrill of desert adventures and camel trekking.',
                            ],
                            'ar' => [
                                'name' => 'رحلات السفاري الصحراوية',
                                'slug' => 'سفاري-صحراوية',
                                'description' => 'اختبر إثارة مغامرات الصحراء ورحلات الجمال.',
                            ],
                        ],
                    ],
                    [
                        'position' => 4,
                        'translations' => [
                            'en' => [
                                'name' => 'Mountain Trekking',
                                'slug' => 'mountain-trekking',
                                'description' => 'Challenging hikes and mountain climbing experiences.',
                            ],
                            'ar' => [
                                'name' => 'تسلق الجبال',
                                'slug' => 'تسلق-الجبال',
                                'description' => 'مسارات تحدي وتجارب تسلق الجبال.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'parent_id' => null,
                'position' => 3,
                'translations' => [
                    'en' => [
                        'name' => 'Luxury Tours',
                        'slug' => 'luxury-tours',
                        'description' => 'Premium experiences with high-end accommodations and services.',
                    ],
                    'ar' => [
                        'name' => 'الجولات الفاخرة',
                        'slug' => 'جولات-فاخرة',
                        'description' => 'تجارب متميزة مع إقامة وخدمات راقية.',
                    ],
                ],
                'children' => [
                    [
                        'position' => 5,
                        'translations' => [
                            'en' => [
                                'name' => 'Private Tours',
                                'slug' => 'private-tours',
                                'description' => 'Exclusive private tours with personalized itineraries.',
                            ],
                            'ar' => [
                                'name' => 'الجولات الخاصة',
                                'slug' => 'جولات-خاصة',
                                'description' => 'جولات خاصة حصرية مع برامج مخصصة.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'parent_id' => null,
                'position' => 4,
                'translations' => [
                    'en' => [
                        'name' => 'Spiritual Tours',
                        'slug' => 'spiritual-tours',
                        'description' => 'Religious and spiritual journeys to sacred places.',
                    ],
                    'ar' => [
                        'name' => 'الجولات الروحية',
                        'slug' => 'جولات-روحية',
                        'description' => 'رحلات دينية وروحية إلى الأماكن المقدسة.',
                    ],
                ],
            ],
            [
                'parent_id' => null,
                'position' => 5,
                'translations' => [
                    'en' => [
                        'name' => 'Family Tours',
                        'slug' => 'family-tours',
                        'description' => 'Family-friendly tours suitable for all ages.',
                    ],
                    'ar' => [
                        'name' => 'جولات العائلة',
                        'slug' => 'جولات-العائلة',
                        'description' => 'جولات مناسبة للعائلة لجميع الأعمار.',
                    ],
                ],
            ],
        ];

        $this->createCategories($categories);
    }

    private function createCategories($categories, $parentId = null)
    {
        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            $translations = $categoryData['translations'];
            unset($categoryData['children'], $categoryData['translations']);

            $categoryData['parent_id'] = $parentId;
            $category = TourCategory::create($categoryData);

            foreach ($translations as $locale => $translationData) {
                TourCategoryTranslation::create([
                    'category_id' => $category->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                    'slug' => $translationData['slug'],
                    'description' => $translationData['description'],
                ]);
            }

            if (!empty($children)) {
                $this->createCategories($children, $category->id);
            }
        }
    }
}
