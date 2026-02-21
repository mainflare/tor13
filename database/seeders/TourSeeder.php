<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourTranslation;
use App\Models\TourItinerary;
use App\Models\TourExtra;
use App\Models\Destination;
use App\Models\TourCategory;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $tours = [
            [
                'destination_name' => 'Pyramids of Giza',
                'category_name' => 'Archaeological Tours',
                'base_price_usd' => 89.00,
                'duration_days' => 1,
                'min_group_size' => 1,
                'max_group_size' => 20,
                'status' => 'published',
                'featured' => true,
                'avg_rating' => 4.8,
                'review_count' => 245,
                'tags' => ['ancient', 'unesco', 'archaeological', 'full-day', 'guided'],
                'translations' => [
                    'en' => [
                        'title' => 'Full Day Pyramids of Giza Tour',
                        'slug' => 'pyramids-giza-full-day-tour',
                        'short_description' => 'Explore the ancient Pyramids of Giza and the Great Sphinx on this comprehensive full-day tour.',
                        'long_description' => 'Embark on an unforgettable journey to one of the Seven Wonders of the Ancient World. This comprehensive full-day tour takes you to the iconic Pyramids of Giza, where you\'ll marvel at the Great Pyramid of Khufu, the Pyramid of Khafre, and the Pyramid of Menkaure. Stand in awe before the enigmatic Great Sphinx and learn about the fascinating history and mysteries of these ancient monuments from your expert guide.',
                        'itinerary' => '<h3>Morning</h3><p>8:00 AM - Hotel pickup<br>9:00 AM - Arrive at Giza Plateau<br>9:30 AM - Visit Great Pyramid of Khufu<br>10:30 AM - Explore Pyramid of Khafre</p><h3>Afternoon</h3><p>12:00 PM - Lunch break<br>1:00 PM - Visit Great Sphinx<br>2:00 PM - Photo opportunities at panoramic viewpoint<br>3:00 PM - Return to hotel</p>',
                        'highlights' => [
                            'Visit all three main pyramids of Giza',
                            'Stand before the Great Sphinx',
                            'Professional Egyptologist guide',
                            'Small group experience',
                            'Hotel pickup and drop-off included'
                        ],
                        'seo_title' => 'Pyramids of Giza Full Day Tour - Ancient Egypt Experience',
                        'seo_description' => 'Join our full day tour to the Pyramids of Giza and Great Sphinx. Expert guide, small groups, hotel pickup included. Book your ancient Egypt adventure now!',
                        'published_at' => now(),
                    ],
                    'ar' => [
                        'title' => 'جولة يوم كامل لأهرامات الجيزة',
                        'slug' => 'جولة-اهرامات-الجيزة-يوم-كامل',
                        'short_description' => 'استكشف أهرامات الجيزة القديمة وأبو الهول في هذه الجولة الشاملة ليوم كامل.',
                        'long_description' => 'انطلق في رحلة لا تُنسى إلى إحدى عجائب الدنيا السبع في العالم القديم. تأخذك هذه الجولة الشاملة ليوم كامل إلى أهرامات الجيزة الشهيرة، حيث ستذهل بالهرم الأكبر لخوفو وهرم خفرع وهرم منقرع. قف بخشوع أمام أبو الهول الغامض وتعلم عن التاريخ الرائع وأسرار هذه المعالم القديمة من دليلك الخبير.',
                        'itinerary' => '<h3>الصباح</h3><p>8:00 صباحاً - الاستقبال من الفندق<br>9:00 صباحاً - الوصول إلى هضبة الجيزة<br>9:30 صباحاً - زيارة الهرم الأكبر لخوفو<br>10:30 صباحاً - استكشاف هرم خفرع</p><h3>بعد الظهر</h3><p>12:00 ظهراً - استراحة غداء<br>1:00 ظهراً - زيارة أبو الهول<br>2:00 ظهراً - فرص التصوير في النقطة البانورامية<br>3:00 ظهراً - العودة إلى الفندق</p>',
                        'highlights' => [
                            'زيارة جميع الأهرامات الثلاثة الرئيسية في الجيزة',
                            'الوقوف أمام أبو الهول العظيم',
                            'دليل عالم مصريات محترف',
                            'تجربة مجموعة صغيرة',
                            'الاستقبال والتوصيل من الفندق مشمول'
                        ],
                        'seo_title' => 'جولة أهرامات الجيزة يوم كامل - تجربة مصر القديمة',
                        'seo_description' => 'انضم إلى جولتنا ليوم كامل لأهرامات الجيزة وأبو الهول. دليل خبير، مجموعات صغيرة، استقبال من الفندق مشمول.',
                        'published_at' => now(),
                    ],
                ],
                'itineraries' => [
                    ['day_number' => 1, 'title' => 'Giza Plateau Exploration', 'description' => 'Full day exploring the pyramids and sphinx'],
                ],
                'extras' => [
                    ['name' => 'Camel Ride', 'price_usd' => 15.00, 'description' => '30-minute camel ride around the pyramids'],
                    ['name' => 'Interior Pyramid Visit', 'price_usd' => 25.00, 'description' => 'Enter the Great Pyramid chamber'],
                    ['name' => 'Professional Photography', 'price_usd' => 35.00, 'description' => 'Professional photographer for memorable shots'],
                ],
            ],
            [
                'destination_name' => 'Petra',
                'category_name' => 'Archaeological Tours',
                'base_price_usd' => 145.00,
                'duration_days' => 2,
                'min_group_size' => 2,
                'max_group_size' => 15,
                'status' => 'published',
                'featured' => true,
                'avg_rating' => 4.9,
                'review_count' => 189,
                'tags' => ['ancient', 'unesco', 'archaeological', 'multi-day', 'guided', 'hiking'],
                'translations' => [
                    'en' => [
                        'title' => 'Petra Archaeological Wonder 2-Day Tour',
                        'slug' => 'petra-archaeological-2-day-tour',
                        'short_description' => 'Discover the ancient city of Petra over two days with expert guides and comfortable accommodations.',
                        'long_description' => 'Experience the magic of Petra, Jordan\'s crown jewel and one of the New Seven Wonders of the World. This two-day adventure takes you through the narrow Siq canyon to reveal the magnificent Treasury, explore the Royal Tombs, and hike to the Monastery. Stay overnight in Wadi Musa and enjoy traditional Jordanian hospitality.',
                        'itinerary' => '<h3>Day 1</h3><p>Morning arrival at Petra<br>Walk through the Siq<br>Visit the Treasury<br>Explore Street of Facades<br>Royal Tombs visit<br>Evening at hotel</p><h3>Day 2</h3><p>Early morning hike to Monastery<br>Panoramic viewpoints<br>High Place of Sacrifice<br>Final exploration time<br>Departure</p>',
                        'highlights' => [
                            'UNESCO World Heritage Site',
                            'Walk through the iconic Siq canyon',
                            'Marvel at the Treasury facade',
                            'Hike to the Monastery',
                            'Expert archaeological guide',
                            'Overnight accommodation included'
                        ],
                        'seo_title' => 'Petra 2-Day Archaeological Tour - Jordan\'s Ancient Wonder',
                        'seo_description' => 'Explore Petra\'s Treasury, Monastery and Royal Tombs on this 2-day guided tour. UNESCO site, expert guides, accommodation included.',
                        'published_at' => now(),
                    ],
                    'ar' => [
                        'title' => 'جولة البتراء الأثرية لمدة يومين',
                        'slug' => 'جولة-البتراء-الاثرية-يومين',
                        'short_description' => 'اكتشف مدينة البتراء القديمة على مدى يومين مع أدلاء خبراء وإقامة مريحة.',
                        'long_description' => 'اختبر سحر البتراء، جوهرة الأردن التاجية وواحدة من عجائب الدنيا السبع الجديدة. تأخذك هذه المغامرة لمدة يومين عبر ممر السيق الضيق لتكشف عن الخزنة الرائعة، وتستكشف المقابر الملكية، وتتسلق إلى الدير.',
                        'itinerary' => '<h3>اليوم الأول</h3><p>الوصول صباحاً إلى البتراء<br>المشي عبر السيق<br>زيارة الخزنة<br>استكشاف شارع الواجهات<br>زيارة المقابر الملكية<br>المساء في الفندق</p><h3>اليوم الثاني</h3><p>تسلق مبكر إلى الدير<br>نقاط المشاهدة البانورامية<br>المكان المرتفع للتضحية<br>وقت استكشاف نهائي<br>المغادرة</p>',
                        'highlights' => [
                            'موقع التراث العالمي لليونسكو',
                            'المشي عبر ممر السيق الشهير',
                            'الإعجاب بواجهة الخزنة',
                            'تسلق إلى الدير',
                            'دليل أثري خبير',
                            'إقامة ليلة واحدة مشمولة'
                        ],
                        'seo_title' => 'جولة البتراء الأثرية يومين - عجائب الأردن القديمة',
                        'seo_description' => 'استكشف الخزنة والدير والمقابر الملكية في البتراء في هذه الجولة المصحوبة بمرشدين لمدة يومين.',
                        'published_at' => now(),
                    ],
                ],
                'itineraries' => [
                    ['day_number' => 1, 'title' => 'Petra Main Trail', 'description' => 'Treasury, Royal Tombs, and main archaeological sites'],
                    ['day_number' => 2, 'title' => 'Monastery Hike', 'description' => 'Challenging hike to the Monastery and panoramic views'],
                ],
                'extras' => [
                    ['name' => 'Petra by Night', 'price_usd' => 20.00, 'description' => 'Magical candlelit experience at the Treasury'],
                    ['name' => 'Horseback to Siq', 'price_usd' => 18.00, 'description' => 'Horse ride from entrance to Siq beginning'],
                    ['name' => 'Local Guide Extension', 'price_usd' => 40.00, 'description' => 'Additional local Bedouin guide for deeper insights'],
                ],
            ],
            [
                'destination_name' => 'Cappadocia',
                'category_name' => 'Adventure Tours',
                'base_price_usd' => 285.00,
                'duration_days' => 3,
                'min_group_size' => 2,
                'max_group_size' => 12,
                'status' => 'published',
                'featured' => true,
                'avg_rating' => 4.7,
                'review_count' => 156,
                'tags' => ['adventure', 'hot-air-balloon', 'luxury', 'multi-day', 'scenic', 'photography'],
                'translations' => [
                    'en' => [
                        'title' => 'Cappadocia Hot Air Balloon & Cave Adventure',
                        'slug' => 'cappadocia-balloon-cave-adventure',
                        'short_description' => 'Experience magical hot air balloon rides over fairy chimneys and explore ancient underground cities.',
                        'long_description' => 'Discover the otherworldly landscape of Cappadocia on this 3-day adventure. Float above the fairy chimneys in a hot air balloon at sunrise, explore ancient underground cities, visit cave churches with Byzantine frescoes, and stay in a unique cave hotel. This tour combines adventure with comfort and cultural discovery.',
                        'itinerary' => '<h3>Day 1</h3><p>Arrival and cave hotel check-in<br>Goreme Open Air Museum<br>Pasabag Valley fairy chimneys<br>Avanos pottery workshop<br>Sunset at Red Valley</p><h3>Day 2</h3><p>Early morning hot air balloon flight<br>Champagne breakfast<br>Underground city exploration<br>Ihlara Valley hiking<br>Selime Monastery visit</p><h3>Day 3</h3><p>Rose Valley sunrise<br>Uchisar Castle<br>Local crafts shopping<br>Departure</p>',
                        'highlights' => [
                            'Hot air balloon flight over fairy chimneys',
                            'Stay in authentic cave hotel',
                            'Explore underground cities',
                            'Byzantine cave churches',
                            'Traditional pottery workshop',
                            'Professional photography opportunities'
                        ],
                        'seo_title' => 'Cappadocia Hot Air Balloon Tour - 3 Day Cave Adventure',
                        'seo_description' => '3-day Cappadocia adventure with hot air balloon flights, underground cities, cave hotels. Unforgettable Turkey experience!',
                        'published_at' => now(),
                    ],
                    'ar' => [
                        'title' => 'مغامرة كابادوكيا بالمنطاد والكهوف',
                        'slug' => 'مغامرة-كابادوكيا-منطاد-كهوف',
                        'short_description' => 'اختبر رحلات المنطاد الهوائي السحرية فوق مداخن الجنيات واستكشف المدن تحت الأرض القديمة.',
                        'long_description' => 'اكتشف المناظر الطبيعية الفريدة لكابادوكيا في هذه المغامرة لمدة 3 أيام. اطفو فوق مداخن الجنيات في منطاد هوائي عند شروق الشمس، واستكشف المدن تحت الأرض القديمة، وزر كنائس الكهوف مع اللوحات الجدارية البيزنطية، وأقم في فندق كهف فريد.',
                        'itinerary' => '<h3>اليوم الأول</h3><p>الوصول وتسجيل الوصول في فندق الكهف<br>متحف جوريم في الهواء الطلق<br>مداخن الجنيات في وادي باشا باغ<br>ورشة الفخار في أفانوس<br>غروب الشمس في الوادي الأحمر</p><h3>اليوم الثاني</h3><p>رحلة مبكرة بالمنطاد الهوائي<br>إفطار بالشمبانيا<br>استكشاف المدينة تحت الأرض<br>المشي في وادي إهلارا<br>زيارة دير سليمة</p><h3>اليوم الثالث</h3><p>شروق الشمس في وادي الورد<br>قلعة أوتشهيسار<br>تسوق الحرف المحلية<br>المغادرة</p>',
                        'highlights' => [
                            'رحلة منطاد هوائي فوق مداخن الجنيات',
                            'إقامة في فندق كهف أصيل',
                            'استكشاف المدن تحت الأرض',
                            'كنائس الكهوف البيزنطية',
                            'ورشة الفخار التقليدية',
                            'فرص تصوير احترافية'
                        ],
                        'seo_title' => 'جولة منطاد كابادوكيا - مغامرة الكهوف 3 أيام',
                        'seo_description' => 'مغامرة كابادوكيا لمدة 3 أيام مع رحلات المنطاد الهوائي والمدن تحت الأرض وفنادق الكهوف.',
                        'published_at' => now(),
                    ],
                ],
                'itineraries' => [
                    ['day_number' => 1, 'title' => 'Goreme & Valleys', 'description' => 'Open air museum, fairy chimneys, and sunset viewing'],
                    ['day_number' => 2, 'title' => 'Balloon & Underground', 'description' => 'Hot air balloon flight and underground city exploration'],
                    ['day_number' => 3, 'title' => 'Castle & Departure', 'description' => 'Final sightseeing and departure'],
                ],
                'extras' => [
                    ['name' => 'Private Balloon Basket', 'price_usd' => 150.00, 'description' => 'Exclusive private balloon basket for 2 people'],
                    ['name' => 'ATV Safari', 'price_usd' => 45.00, 'description' => '2-hour ATV adventure through valleys'],
                    ['name' => 'Turkish Cooking Class', 'price_usd' => 35.00, 'description' => 'Learn to cook traditional Turkish dishes'],
                ],
            ],
            [
                'destination_name' => 'Sahara Desert',
                'category_name' => 'Desert Safari',
                'base_price_usd' => 195.00,
                'duration_days' => 2,
                'min_group_size' => 2,
                'max_group_size' => 8,
                'status' => 'published',
                'featured' => true,
                'avg_rating' => 4.6,
                'review_count' => 98,
                'tags' => ['desert', 'safari', 'camel-riding', 'overnight', 'cultural-immersion', 'sunrise', 'sunset'],
                'translations' => [
                    'en' => [
                        'title' => 'Sahara Desert Camel Trek & Camp Experience',
                        'slug' => 'sahara-desert-camel-trek-camp',
                        'short_description' => 'Experience the magic of the Sahara with camel trekking and overnight desert camping under the stars.',
                        'long_description' => 'Journey into the heart of the Sahara Desert for an unforgettable 2-day adventure. Ride camels across golden dunes, witness spectacular sunsets and sunrises, and spend the night in a traditional Berber camp under a blanket of stars. Experience authentic desert life with traditional music, local cuisine, and Berber hospitality.',
                        'itinerary' => '<h3>Day 1</h3><p>Departure to Sahara<br>Arrival at dune base<br>Camel caravan begins<br>Sunset at camp location<br>Traditional dinner and music<br>Night under stars</p><h3>Day 2</h3><p>Sunrise over dunes<br>Breakfast in desert<br>Camel return journey<br>Visit Berber village<br>Return to base</p>',
                        'highlights' => [
                            'Camel trekking across golden dunes',
                            'Overnight in traditional desert camp',
                            'Spectacular desert sunrise and sunset',
                            'Traditional Berber music and cuisine',
                            'Stargazing in pristine skies',
                            'Cultural exchange with nomadic families'
                        ],
                        'seo_title' => 'Sahara Desert Camel Trek - 2 Day Desert Camp Experience',
                        'seo_description' => 'Experience the Sahara Desert with camel trekking, overnight camping, and Berber culture. Unforgettable Morocco desert adventure!',
                        'published_at' => now(),
                    ],
                    'ar' => [
                        'title' => 'رحلة الجمال والتخييم في الصحراء الكبرى',
                        'slug' => 'رحلة-جمال-تخييم-صحراء',
                        'short_description' => 'اختبر سحر الصحراء الكبرى مع رحلة الجمال والتخييم الليلي تحت النجوم.',
                        'long_description' => 'رحلة إلى قلب الصحراء الكبرى لمغامرة لا تُنسى لمدة يومين. اركب الجمال عبر الكثبان الذهبية، واشهد غروب وشروق الشمس المذهل، وأمض الليل في مخيم بربري تقليدي تحت بطانية من النجوم.',
                        'itinerary' => '<h3>اليوم الأول</h3><p>المغادرة إلى الصحراء<br>الوصول إلى قاعدة الكثبان<br>بداية قافلة الجمال<br>غروب الشمس في موقع المخيم<br>عشاء تقليدي وموسيقى<br>ليلة تحت النجوم</p><h3>اليوم الثاني</h3><p>شروق الشمس فوق الكثبان<br>إفطار في الصحراء<br>رحلة العودة بالجمال<br>زيارة قرية بربرية<br>العودة إلى القاعدة</p>',
                        'highlights' => [
                            'رحلة الجمال عبر الكثبان الذهبية',
                            'مبيت في مخيم صحراوي تقليدي',
                            'شروق وغروب شمس صحراوي مذهل',
                            'موسيقى ومأكولات بربرية تقليدية',
                            'مراقبة النجوم في سماء صافية',
                            'تبادل ثقافي مع العائلات البدوية'
                        ],
                        'seo_title' => 'رحلة جمال الصحراء الكبرى - تجربة تخييم صحراوي يومين',
                        'seo_description' => 'اختبر الصحراء الكبرى مع رحلة الجمال والتخييم الليلي والثقافة البربرية.',
                        'published_at' => now(),
                    ],
                ],
                'itineraries' => [
                    ['day_number' => 1, 'title' => 'Into the Sahara', 'description' => 'Camel trek to desert camp, sunset viewing, traditional dinner'],
                    ['day_number' => 2, 'title' => 'Desert Dawn', 'description' => 'Sunrise experience, village visit, return journey'],
                ],
                'extras' => [
                    ['name' => 'Sandboarding', 'price_usd' => 25.00, 'description' => 'Sandboarding down the dunes adventure'],
                    ['name' => 'Photography Workshop', 'price_usd' => 40.00, 'description' => 'Desert photography tips and techniques'],
                    ['name' => 'Extended Stargazing', 'price_usd' => 15.00, 'description' => 'Astronomy guide for enhanced stargazing experience'],
                ],
            ],
            [
                'destination_name' => 'Burj Khalifa',
                'category_name' => 'Private Tours',
                'base_price_usd' => 125.00,
                'duration_days' => 1,
                'min_group_size' => 1,
                'max_group_size' => 6,
                'status' => 'published',
                'featured' => false,
                'avg_rating' => 4.5,
                'review_count' => 67,
                'tags' => ['luxury', 'city', 'modern', 'panoramic', 'private-tour', 'full-day'],
                'translations' => [
                    'en' => [
                        'title' => 'Dubai Luxury City Tour with Burj Khalifa',
                        'slug' => 'dubai-luxury-burj-khalifa-tour',
                        'short_description' => 'Explore modern Dubai\'s iconic landmarks including Burj Khalifa, Dubai Mall, and luxury districts.',
                        'long_description' => 'Experience the glamour and luxury of modern Dubai on this comprehensive city tour. Visit the world\'s tallest building Burj Khalifa, explore the massive Dubai Mall, cruise along Dubai Marina, and discover the opulent Palm Jumeirah. Perfect for first-time visitors wanting to see Dubai\'s most famous attractions.',
                        'itinerary' => '<h3>Morning</h3><p>9:00 AM - Hotel pickup<br>9:30 AM - Dubai Mall exploration<br>11:00 AM - Burj Khalifa observation deck<br>12:00 PM - Dubai Fountain show</p><h3>Afternoon</h3><p>1:00 PM - Lunch at luxury restaurant<br>2:30 PM - Palm Jumeirah drive<br>3:30 PM - Dubai Marina walk<br>4:30 PM - Traditional souks visit<br>6:00 PM - Return to hotel</p>',
                        'highlights' => [
                            'Burj Khalifa At The Top experience',
                            'Dubai Mall and aquarium visit',
                            'Palm Jumeirah exploration',
                            'Dubai Marina waterfront',
                            'Traditional souk experience',
                            'Luxury transportation included'
                        ],
                        'seo_title' => 'Dubai City Tour with Burj Khalifa - Luxury Experience',
                        'seo_description' => 'Explore Dubai\'s iconic landmarks including Burj Khalifa, Dubai Mall, Palm Jumeirah. Luxury tour with expert guide.',
                        'published_at' => now(),
                    ],
                    'ar' => [
                        'title' => 'جولة دبي الفاخرة مع برج خليفة',
                        'slug' => 'جولة-دبي-فاخرة-برج-خليفة',
                        'short_description' => 'استكشف معالم دبي الحديثة الشهيرة بما في ذلك برج خليفة ودبي مول والأحياء الفاخرة.',
                        'long_description' => 'اختبر بريق وفخامة دبي الحديثة في هذه الجولة الشاملة للمدينة. زر أطول مبنى في العالم برج خليفة، واستكشف دبي مول الضخم، واستمتع بجولة في دبي مارينا، واكتشف نخلة جميرا الفخمة.',
                        'itinerary' => '<h3>الصباح</h3><p>9:00 صباحاً - الاستقبال من الفندق<br>9:30 صباحاً - استكشاف دبي مول<br>11:00 صباحاً - منصة مراقبة برج خليفة<br>12:00 ظهراً - عرض نافورة دبي</p><h3>بعد الظهر</h3><p>1:00 ظهراً - غداء في مطعم فاخر<br>2:30 ظهراً - جولة نخلة جميرا<br>3:30 ظهراً - نزهة دبي مارينا<br>4:30 ظهراً - زيارة الأسواق التقليدية<br>6:00 مساءً - العودة إلى الفندق</p>',
                        'highlights' => [
                            'تجربة برج خليفة أت ذا توب',
                            'زيارة دبي مول والأكواريوم',
                            'استكشاف نخلة جميرا',
                            'واجهة دبي مارينا المائية',
                            'تجربة السوق التقليدي',
                            'وسائل نقل فاخرة مشمولة'
                        ],
                        'seo_title' => 'جولة مدينة دبي مع برج خليفة - تجربة فاخرة',
                        'seo_description' => 'استكشف معالم دبي الشهيرة بما في ذلك برج خليفة ودبي مول ونخلة جميرا. جولة فاخرة مع دليل خبير.',
                        'published_at' => now(),
                    ],
                ],
                'itineraries' => [
                    ['day_number' => 1, 'title' => 'Modern Dubai Highlights', 'description' => 'Complete tour of Dubai\'s modern attractions and luxury districts'],
                ],
                'extras' => [
                    ['name' => 'Helicopter Tour', 'price_usd' => 350.00, 'description' => '25-minute helicopter flight over Dubai'],
                    ['name' => 'Luxury Yacht Cruise', 'price_usd' => 180.00, 'description' => '2-hour luxury yacht experience'],
                    ['name' => 'Fine Dining Upgrade', 'price_usd' => 85.00, 'description' => 'Upgrade to Michelin-star restaurant'],
                ],
            ],
        ];

        foreach ($tours as $tourData) {
            $destinationName = $tourData['destination_name'];
            $categoryName = $tourData['category_name'];
            $tags = $tourData['tags'];
            $translations = $tourData['translations'];
            $itineraries = $tourData['itineraries'];
            $extras = $tourData['extras'];

            // Remove non-model fields
            unset(
                $tourData['destination_name'],
                $tourData['category_name'],
                $tourData['tags'],
                $tourData['translations'],
                $tourData['itineraries'],
                $tourData['extras']
            );

            // Find destination
            $destination = Destination::whereHas('translations', function ($q) use ($destinationName) {
                $q->where('name', $destinationName);
            })->first();

            // Find category
            $category = TourCategory::whereHas('translations', function ($q) use ($categoryName) {
                $q->where('name', $categoryName);
            })->first();

            if (!$destination || !$category)
                continue;

            $tourData['destination_id'] = $destination->id;
            $tourData['category_id'] = $category->id;

            $tour = Tour::create($tourData);

            // Create translations
            foreach ($translations as $locale => $translationData) {
                TourTranslation::create([
                    'tour_id' => $tour->id,
                    'locale' => $locale,
                    'title' => $translationData['title'],
                    'slug' => $translationData['slug'],
                    'short_description' => $translationData['short_description'],
                    'long_description' => $translationData['long_description'],
                    'itinerary' => $translationData['itinerary'],
                    'highlights' => $translationData['highlights'],
                    'seo_title' => $translationData['seo_title'],
                    'seo_description' => $translationData['seo_description'],
                    'published_at' => $translationData['published_at'],
                ]);
            }

            // Create itineraries
            foreach ($itineraries as $itinerary) {
                TourItinerary::create([
                    'tour_id' => $tour->id,
                    'day_number' => $itinerary['day_number'],
                    'title' => $itinerary['title'],
                    'content' => $itinerary['description'],
                ]);
            }

            // Create extras
            foreach ($extras as $extra) {
                TourExtra::create([
                    'tour_id' => $tour->id,
                    'title' => $extra['name'],
                    'price_usd' => $extra['price_usd'],
                    // Note: description field removed as it doesn't exist in tour_extras table
                ]);
            }

            // Attach tags
            $tagIds = Tag::whereIn('slug', $tags)->pluck('id')->toArray();
            $tour->tags()->attach($tagIds);
        }
    }
}
