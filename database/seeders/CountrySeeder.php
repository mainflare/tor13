<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\CountryTranslation;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [

                'name' => 'Egypt',
                'flag' => '🇪🇬',
                'iso2' => 'EG',
                'active' => 1,
                'position' => 1,
                'translations' => [
                    'en' => [
                        'name' => 'Egypt',
                        'slug' => 'egypt',
                        'description' => 'Egypt is a transcontinental country spanning the northeast corner of Africa and the Sinai Peninsula in the southwest corner of Asia. Known for its ancient civilization, pyramids, and the Nile River.',
                        'seo_title' => 'Egypt Travel Guide - Discover Ancient Wonders',
                        'seo_description' => 'Explore Egypt\'s ancient pyramids, temples, and cruise the Nile River. Discover the land of pharaohs with our comprehensive Egypt travel guide.',
                    ],
                    'ar' => [
                        'name' => 'مصر',
                        'slug' => 'مصر',
                        'description' => 'مصر دولة عابرة للقارات تمتد عبر الزاوية الشمالية الشرقية لأفريقيا وشبه جزيرة سيناء في الزاوية الجنوبية الغربية لآسيا. تشتهر بحضارتها القديمة والأهرامات ونهر النيل.',
                        'seo_title' => 'دليل السفر إلى مصر - اكتشف العجائب القديمة',
                        'seo_description' => 'استكشف الأهرامات القديمة والمعابد في مصر واستمتع برحلة نيلية. اكتشف أرض الفراعنة مع دليل السفر الشامل لمصر.',
                    ],
                ],
            ],
            [

                'name' => 'Jordan',
                'flag' => '🇯🇴',
                'iso2' => 'JO',
                'active' => 1,
                'position' => 2,
                'translations' => [
                    'en' => [
                        'name' => 'Jordan',
                        'slug' => 'jordan',
                        'description' => 'Jordan is an Arab nation on the east bank of the Jordan River. Known for the ancient city of Petra, the Dead Sea, and Wadi Rum desert.',
                        'seo_title' => 'Jordan Travel Guide - Ancient Petra & Beyond',
                        'seo_description' => 'Discover Jordan\'s ancient wonders including Petra, Dead Sea, and Wadi Rum. Your complete guide to exploring the Hashemite Kingdom.',
                    ],
                    'ar' => [
                        'name' => 'الأردن',
                        'slug' => 'الاردن',
                        'description' => 'الأردن دولة عربية تقع على الضفة الشرقية لنهر الأردن. تشتهر بمدينة البتراء القديمة والبحر الميت ووادي رم.',
                        'seo_title' => 'دليل السفر إلى الأردن - البتراء القديمة وأكثر',
                        'seo_description' => 'اكتشف عجائب الأردن القديمة بما في ذلك البتراء والبحر الميت ووادي رم. دليلك الشامل لاستكشاف المملكة الهاشمية.',
                    ],
                ],
            ],
            [

                'name' => 'Turkey',
                'flag' => '🇹🇷',
                'iso2' => 'TR',
                'active' => 1,
                'position' => 3,
                'translations' => [
                    'en' => [
                        'name' => 'Turkey',
                        'slug' => 'turkey',
                        'description' => 'Turkey is a transcontinental country straddling Southeastern Europe and Western Asia. Known for Istanbul, Cappadocia, and its rich Ottoman heritage.',
                        'seo_title' => 'Turkey Travel Guide - Istanbul, Cappadocia & More',
                        'seo_description' => 'Explore Turkey\'s diverse landscapes from Istanbul\'s historic sites to Cappadocia\'s fairy chimneys. Your complete Turkey travel guide.',
                    ],
                    'ar' => [
                        'name' => 'تركيا',
                        'slug' => 'تركيا',
                        'description' => 'تركيا دولة عابرة للقارات تمتد عبر جنوب شرق أوروبا وغرب آسيا. تشتهر بإسطنبول وكابادوكيا وتراثها العثماني الغني.',
                        'seo_title' => 'دليل السفر إلى تركيا - إسطنبول وكابادوكيا والمزيد',
                        'seo_description' => 'استكشف المناظر الطبيعية المتنوعة في تركيا من المواقع التاريخية في إسطنبول إلى مداخن الجنيات في كابادوكيا.',
                    ],
                ],
            ],
            [
                'name' => 'Morocco',
                'flag' => '🇲🇦',
                'iso2' => 'MA',
                'active' => 1,
                'position' => 4,
                'translations' => [
                    'en' => [
                        'name' => 'Morocco',
                        'slug' => 'morocco',
                        'description' => 'Morocco is a North African country known for its vibrant markets, Atlas Mountains, Sahara Desert, and imperial cities like Marrakech and Fes.',
                        'seo_title' => 'Morocco Travel Guide - Marrakech, Sahara & Atlas Mountains',
                        'seo_description' => 'Discover Morocco\'s imperial cities, trek the Atlas Mountains, and experience the Sahara Desert. Your ultimate Morocco travel guide.',
                    ],
                    'ar' => [
                        'name' => 'المغرب',
                        'slug' => 'المغرب',
                        'description' => 'المغرب دولة في شمال أفريقيا تشتهر بأسواقها النابضة بالحياة وجبال الأطلس وصحراء الصحراء والمدن الإمبراطورية مثل مراكش وفاس.',
                        'seo_title' => 'دليل السفر إلى المغرب - مراكش والصحراء وجبال الأطلس',
                        'seo_description' => 'اكتشف المدن الإمبراطورية في المغرب، وتنزه في جبال الأطلس، واختبر صحراء الصحراء الكبرى.',
                    ],
                ],
            ],
            [

                'name' => 'United Arab Emirates',
                'flag' => '🇦🇪',
                'iso2' => 'AE',
                'active' => 1,
                'position' => 5,
                'translations' => [
                    'en' => [
                        'name' => 'United Arab Emirates',
                        'slug' => 'uae',
                        'description' => 'The UAE is a federation of seven emirates known for luxury shopping, ultramodern architecture, and vibrant nightlife scene, particularly in Dubai and Abu Dhabi.',
                        'seo_title' => 'UAE Travel Guide - Dubai, Abu Dhabi & Beyond',
                        'seo_description' => 'Explore the luxury and innovation of the UAE. From Dubai\'s skyscrapers to Abu Dhabi\'s culture, discover the Emirates.',
                    ],
                    'ar' => [
                        'name' => 'دولة الإمارات العربية المتحدة',
                        'slug' => 'الامارات',
                        'description' => 'دولة الإمارات العربية المتحدة اتحاد من سبع إمارات تشتهر بالتسوق الفاخر والهندسة المعمارية فائقة الحداثة ومشهد الحياة الليلية النابض بالحياة.',
                        'seo_title' => 'دليل السفر إلى الإمارات - دبي وأبو ظبي والمزيد',
                        'seo_description' => 'استكشف الفخامة والابتكار في دولة الإمارات العربية المتحدة. من ناطحات السحاب في دبي إلى ثقافة أبو ظبي.',
                    ],
                ],
            ],
        ];

        foreach ($countries as $countryData) {
            $translations = $countryData['translations'];
            unset($countryData['translations']);

            $country = Country::create($countryData);

            foreach ($translations as $locale => $translationData) {
                CountryTranslation::create([
                    'country_id' => $country->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                    'title' => $translationData['name'],
                    'slug' => $translationData['slug'],
                    'description' => $translationData['description'],
                    'seo_title' => $translationData['seo_title'],
                    'seo_description' => $translationData['seo_description'],
                ]);
            }
        }
    }
}
