<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\DestinationTranslation;
use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            // Egypt Destinations
            [
                'country_code' => 'EG',
                'featured' => true,
                'position' => 1,
                'translations' => [
                    'en' => [
                        'name' => 'Pyramids of Giza',
                        'slug' => 'pyramids-of-giza',
                        'description' => 'The iconic pyramids and Great Sphinx, one of the Seven Wonders of the Ancient World.',
                        'seo_title' => 'Visit the Pyramids of Giza - Ancient Wonder of Egypt',
                        'seo_description' => 'Explore the ancient Pyramids of Giza and the Great Sphinx. Discover the mysteries of these iconic Egyptian monuments.',
                    ],
                    'ar' => [
                        'name' => 'أهرامات الجيزة',
                        'slug' => 'اهرامات-الجيزة',
                        'description' => 'الأهرامات الشهيرة وأبو الهول، إحدى عجائب الدنيا السبع في العالم القديم.',
                        'seo_title' => 'زيارة أهرامات الجيزة - العجائب القديمة في مصر',
                        'seo_description' => 'استكشف أهرامات الجيزة القديمة وأبو الهول. اكتشف أسرار هذه المعالم المصرية الشهيرة.',
                    ],
                ],
            ],
            [
                'country_code' => 'EG',
                'featured' => true,
                'position' => 2,
                'translations' => [
                    'en' => [
                        'name' => 'Valley of the Kings',
                        'slug' => 'valley-of-kings',
                        'description' => 'Ancient burial ground of pharaohs with magnificent tombs and hieroglyphics.',
                        'seo_title' => 'Valley of the Kings Luxor - Ancient Egyptian Tombs',
                        'seo_description' => 'Explore the Valley of the Kings in Luxor, home to ancient pharaohs\' tombs including Tutankhamun.',
                    ],
                    'ar' => [
                        'name' => 'وادي الملوك',
                        'slug' => 'وادي-الملوك',
                        'description' => 'مقبرة قديمة للفراعنة مع مقابر رائعة وهيروغليفية.',
                        'seo_title' => 'وادي الملوك الأقصر - مقابر المصريين القدماء',
                        'seo_description' => 'استكشف وادي الملوك في الأقصر، موطن مقابر الفراعنة القدماء بما في ذلك توت عنخ آمون.',
                    ],
                ],
            ],
            [
                'country_code' => 'EG',
                'featured' => false,
                'position' => 3,
                'translations' => [
                    'en' => [
                        'name' => 'Abu Simbel',
                        'slug' => 'abu-simbel',
                        'description' => 'Magnificent rock-cut temples built by Pharaoh Ramesses II.',
                        'seo_title' => 'Abu Simbel Temples - Ramesses II Monument in Aswan',
                        'seo_description' => 'Visit the stunning Abu Simbel temples near Aswan, carved into rock by Pharaoh Ramesses II.',
                    ],
                    'ar' => [
                        'name' => 'أبو سمبل',
                        'slug' => 'ابو-سمبل',
                        'description' => 'معابد رائعة منحوتة في الصخر بناها الفرعون رمسيس الثاني.',
                        'seo_title' => 'معابد أبو سمبل - نصب رمسيس الثاني في أسوان',
                        'seo_description' => 'زر معابد أبو سمبل المذهلة بالقرب من أسوان، المنحوتة في الصخر بواسطة الفرعون رمسيس الثاني.',
                    ],
                ],
            ],

            // Jordan Destinations
            [
                'country_code' => 'JO',
                'featured' => true,
                'position' => 4,
                'translations' => [
                    'en' => [
                        'name' => 'Petra',
                        'slug' => 'petra',
                        'description' => 'The ancient city carved into rose-red cliffs, known as the Lost City.',
                        'seo_title' => 'Petra Jordan - The Lost City Carved in Stone',
                        'seo_description' => 'Discover Petra, Jordan\'s ancient city carved into rose-red cliffs. Explore the Treasury and other magnificent structures.',
                    ],
                    'ar' => [
                        'name' => 'البتراء',
                        'slug' => 'البتراء',
                        'description' => 'المدينة القديمة المنحوتة في الصخور الوردية، المعروفة باسم المدينة المفقودة.',
                        'seo_title' => 'البتراء الأردن - المدينة المفقودة المنحوتة في الحجر',
                        'seo_description' => 'اكتشف البتراء، مدينة الأردن القديمة المنحوتة في الصخور الوردية. استكشف الخزنة وغيرها من الهياكل الرائعة.',
                    ],
                ],
            ],
            [
                'country_code' => 'JO',
                'featured' => false,
                'position' => 5,
                'translations' => [
                    'en' => [
                        'name' => 'Wadi Rum',
                        'slug' => 'wadi-rum',
                        'description' => 'Valley of the Moon - spectacular desert landscape with red sandstone mountains.',
                        'seo_title' => 'Wadi Rum Desert Jordan - Valley of the Moon',
                        'seo_description' => 'Experience the breathtaking Wadi Rum desert in Jordan, known as the Valley of the Moon with its red sandstone formations.',
                    ],
                    'ar' => [
                        'name' => 'وادي رم',
                        'slug' => 'وادي-رم',
                        'description' => 'وادي القمر - منظر صحراوي مذهل مع جبال من الحجر الرملي الأحمر.',
                        'seo_title' => 'صحراء وادي رم الأردن - وادي القمر',
                        'seo_description' => 'اختبر صحراء وادي رم الخلابة في الأردن، المعروفة باسم وادي القمر مع تشكيلات الحجر الرملي الأحمر.',
                    ],
                ],
            ],

            // Turkey Destinations
            [
                'country_code' => 'TR',
                'featured' => true,
                'position' => 6,
                'translations' => [
                    'en' => [
                        'name' => 'Hagia Sophia',
                        'slug' => 'hagia-sophia',
                        'description' => 'Historic architectural marvel that has served as both church and mosque.',
                        'seo_title' => 'Hagia Sophia Istanbul - Historic Byzantine Architecture',
                        'seo_description' => 'Visit the magnificent Hagia Sophia in Istanbul, a masterpiece of Byzantine architecture and UNESCO World Heritage site.',
                    ],
                    'ar' => [
                        'name' => 'آيا صوفيا',
                        'slug' => 'ايا-صوفيا',
                        'description' => 'تحفة معمارية تاريخية خدمت ككنيسة ومسجد.',
                        'seo_title' => 'آيا صوفيا إسطنبول - العمارة البيزنطية التاريخية',
                        'seo_description' => 'زر آيا صوفيا الرائعة في إسطنبول، تحفة من العمارة البيزنطية وموقع التراث العالمي لليونسكو.',
                    ],
                ],
            ],
            [
                'country_code' => 'TR',
                'featured' => true,
                'position' => 7,
                'translations' => [
                    'en' => [
                        'name' => 'Cappadocia',
                        'slug' => 'cappadocia',
                        'description' => 'Fairy chimneys, underground cities, and hot air balloon rides over unique rock formations.',
                        'seo_title' => 'Cappadocia Turkey - Fairy Chimneys & Hot Air Balloons',
                        'seo_description' => 'Experience the magical landscape of Cappadocia with its fairy chimneys, underground cities, and unforgettable hot air balloon rides.',
                    ],
                    'ar' => [
                        'name' => 'كابادوكيا',
                        'slug' => 'كابادوكيا',
                        'description' => 'مداخن الجنيات والمدن تحت الأرض ورحلات المنطاد الهوائي فوق التشكيلات الصخرية الفريدة.',
                        'seo_title' => 'كابادوكيا تركيا - مداخن الجنيات والمناطيد الهوائية',
                        'seo_description' => 'اختبر المناظر الطبيعية السحرية لكابادوكيا مع مداخن الجنيات والمدن تحت الأرض ورحلات المنطاد الهوائي التي لا تُنسى.',
                    ],
                ],
            ],

            // Morocco Destinations
            [
                'country_code' => 'MA',
                'featured' => true,
                'position' => 8,
                'translations' => [
                    'en' => [
                        'name' => 'Marrakech Medina',
                        'slug' => 'marrakech-medina',
                        'description' => 'Historic walled city with bustling souks, palaces, and the famous Jemaa el-Fnaa square.',
                        'seo_title' => 'Marrakech Medina Morocco - Historic Red City',
                        'seo_description' => 'Explore the vibrant Marrakech Medina with its colorful souks, historic palaces, and the lively Jemaa el-Fnaa square.',
                    ],
                    'ar' => [
                        'name' => 'مدينة مراكش',
                        'slug' => 'مدينة-مراكش',
                        'description' => 'مدينة تاريخية محاطة بالأسوار مع أسواق صاخبة وقصور وساحة جامع الفناء الشهيرة.',
                        'seo_title' => 'مدينة مراكش المغرب - المدينة الحمراء التاريخية',
                        'seo_description' => 'استكشف مدينة مراكش النابضة بالحياة مع أسواقها الملونة والقصور التاريخية وساحة جامع الفناء الحيوية.',
                    ],
                ],
            ],
            [
                'country_code' => 'MA',
                'featured' => true,
                'position' => 9,
                'translations' => [
                    'en' => [
                        'name' => 'Sahara Desert',
                        'slug' => 'sahara-desert',
                        'description' => 'Vast desert with golden dunes, camel treks, and starlit desert camps.',
                        'seo_title' => 'Sahara Desert Morocco - Desert Adventure & Camel Trekking',
                        'seo_description' => 'Experience the magic of the Sahara Desert in Morocco with camel trekking, desert camps, and stunning sunrise over the dunes.',
                    ],
                    'ar' => [
                        'name' => 'الصحراء الكبرى',
                        'slug' => 'الصحراء-الكبرى',
                        'description' => 'صحراء شاسعة مع كثبان ذهبية ورحلات الجمال ومخيمات صحراوية تحت النجوم.',
                        'seo_title' => 'الصحراء الكبرى المغرب - مغامرة صحراوية ورحلات الجمال',
                        'seo_description' => 'اختبر سحر الصحراء الكبرى في المغرب مع رحلات الجمال والمخيمات الصحراوية وشروق الشمس المذهل فوق الكثبان.',
                    ],
                ],
            ],

            // UAE Destinations
            [
                'country_code' => 'AE',
                'featured' => true,
                'position' => 10,
                'translations' => [
                    'en' => [
                        'name' => 'Burj Khalifa',
                        'slug' => 'burj-khalifa',
                        'description' => 'World\'s tallest building offering breathtaking views of Dubai\'s skyline.',
                        'seo_title' => 'Burj Khalifa Dubai - World\'s Tallest Building',
                        'seo_description' => 'Visit the iconic Burj Khalifa, the world\'s tallest building, and enjoy panoramic views of Dubai from the observation deck.',
                    ],
                    'ar' => [
                        'name' => 'برج خليفة',
                        'slug' => 'برج-خليفة',
                        'description' => 'أطول مبنى في العالم يوفر مناظر خلابة لأفق دبي.',
                        'seo_title' => 'برج خليفة دبي - أطول مبنى في العالم',
                        'seo_description' => 'زر برج خليفة الشهير، أطول مبنى في العالم، واستمتع بالمناظر البانورامية لدبي من منصة المراقبة.',
                    ],
                ],
            ],
            [
                'country_code' => 'AE',
                'featured' => false,
                'position' => 11,
                'translations' => [
                    'en' => [
                        'name' => 'Sheikh Zayed Grand Mosque',
                        'slug' => 'sheikh-zayed-mosque',
                        'description' => 'One of the world\'s largest mosques, a masterpiece of Islamic architecture.',
                        'seo_title' => 'Sheikh Zayed Grand Mosque Abu Dhabi - Islamic Architecture',
                        'seo_description' => 'Explore the magnificent Sheikh Zayed Grand Mosque in Abu Dhabi, one of the largest mosques and a marvel of Islamic architecture.',
                    ],
                    'ar' => [
                        'name' => 'جامع الشيخ زايد الكبير',
                        'slug' => 'جامع-الشيخ-زايد',
                        'description' => 'واحد من أكبر المساجد في العالم، تحفة من العمارة الإسلامية.',
                        'seo_title' => 'جامع الشيخ زايد الكبير أبو ظبي - العمارة الإسلامية',
                        'seo_description' => 'استكشف جامع الشيخ زايد الكبير الرائع في أبو ظبي، واحد من أكبر المساجد وأعجوبة من العمارة الإسلامية.',
                    ],
                ],
            ],
        ];

        foreach ($destinations as $destinationData) {
            $countryCode = $destinationData['country_code'];
            $translations = $destinationData['translations'];
            unset($destinationData['country_code'], $destinationData['translations']);

            // Find country by country_code
            $country = Country::where('iso2', $countryCode)->first();
            if (!$country)
                continue;

            $destinationData['country_id'] = $country->id;
            $destination = Destination::create($destinationData);

            foreach ($translations as $locale => $translationData) {
                DestinationTranslation::create([
                    'destination_id' => $destination->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                    'slug' => $translationData['slug'],
                    'description' => $translationData['description'],
                    'seo_title' => $translationData['seo_title'],
                    'seo_description' => $translationData['seo_description'],
                ]);
            }
        }
    }
}
