<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create blog categories
        $categories = [
            [
                'en' => ['name' => 'Destinations', 'description' => 'Explore amazing travel destinations'],
                'ar' => ['name' => 'وجهات سياحية', 'description' => 'استكشف وجهات سفر مذهلة']
            ],
            [
                'en' => ['name' => 'Travel Tips', 'description' => 'Tips and tricks for travelers'],
                'ar' => ['name' => 'نصائح السفر', 'description' => 'نصائح وحيل للمسافرين']
            ],
            [
                'en' => ['name' => 'Food & Culture', 'description' => 'Culinary experiences and local culture'],
                'ar' => ['name' => 'طعام وثقافة', 'description' => 'تجارب الطهي والثقافة المحلية']
            ],
            [
                'en' => ['name' => 'Adventures', 'description' => 'Thrilling adventure activities'],
                'ar' => ['name' => 'مغامرات', 'description' => 'أنشطة مغامرة مثيرة']
            ],
            [
                'en' => ['name' => 'Festivals', 'description' => 'Cultural festivals around the world'],
                'ar' => ['name' => 'مهرجانات', 'description' => 'مهرجانات ثقافية حول العالم']
            ],
        ];

        $createdCategories = [];
        foreach ($categories as $categoryData) {
            $category = BlogCategory::create(['position' => count($createdCategories) + 1]);

            foreach ($categoryData as $locale => $translation) {
                $category->translations()->create([
                    'locale' => $locale,
                    'name' => $translation['name'],
                    'slug' => Str::slug($translation['name']),
                    'description' => $translation['description'],
                ]);
            }

            $createdCategories[] = $category;
        }

        // Get or create a test author
        $author = User::first();
        if (!$author) {
            $author = User::create([
                'name' => 'John Smith',
                'email' => 'author@example.com',
                'password' => bcrypt('password'),
                'language_pref' => 'en',
            ]);
        }

        // Create blog posts
        $posts = [
            [
                'category' => 0, // Destinations
                'published_days_ago' => 2,
                'en' => [
                    'title' => '10 Best Islands in Greece',
                    'excerpt' => 'The islands of Greece are numerous, and with them come numerous opportunities to explore, have fun, getaway, and vacation.',
                    'content' => '<p>The islands of Greece are numerous, and with them come numerous opportunities to explore, have fun, getaway, and vacation. The list is endless regarding how many unique features are found on these islands.</p><p>From stunning beaches to ancient ruins, each Greek island offers its own unique charm and character. Whether you\'re seeking relaxation on pristine beaches, adventure in crystal-clear waters, or immersion in rich history and culture, the Greek islands have something for everyone.</p><p>In this comprehensive guide, we\'ll explore the ten best Greek islands that should be on every traveler\'s bucket list.</p>',
                ],
                'ar' => [
                    'title' => 'أفضل 10 جزر في اليونان',
                    'excerpt' => 'جزر اليونان عديدة، ومعها تأتي فرص لا حصر لها للاستكشاف والمتعة والهروب والعطلة.',
                    'content' => '<p>جزر اليونان عديدة، ومعها تأتي فرص لا حصر لها للاستكشاف والمتعة والهروب والعطلة. القائمة لا تنتهي فيما يتعلق بعدد الميزات الفريدة الموجودة في هذه الجزر.</p><p>من الشواطئ الخلابة إلى الآثار القديمة، تقدم كل جزيرة يونانية سحرها وشخصيتها الفريدة.</p>',
                ],
            ],
            [
                'category' => 4, // Festivals
                'published_days_ago' => 5,
                'en' => [
                    'title' => 'Cool Escapes & Hidden Gems at Summer in Saudi Arabia',
                    'excerpt' => 'Discover the unexpected side of Saudi Arabia during summer - cool mountain retreats, hidden oases, and cultural experiences.',
                    'content' => '<p>When most people think of Saudi Arabia in summer, they imagine scorching heat and desert landscapes. However, the kingdom offers surprising cool escapes and hidden gems that make summer visits truly memorable.</p><p>From the cool highlands of Abha to the historic sites of AlUla, Saudi Arabia is transforming into a must-visit destination for adventurous travelers.</p>',
                ],
                'ar' => [
                    'title' => 'هروب بارد وجواهر مخفية في صيف المملكة العربية السعودية',
                    'excerpt' => 'اكتشف الجانب غير المتوقع من المملكة العربية السعودية خلال الصيف - ملاذات جبلية باردة وواحات مخفية وتجارب ثقافية.',
                    'content' => '<p>عندما يفكر معظم الناس في المملكة العربية السعودية في الصيف، يتخيلون حرارة حارقة ومناظر صحراوية. ومع ذلك، تقدم المملكة هروبًا باردًا مفاجئًا وجواهر مخفية تجعل الزيارات الصيفية لا تُنسى حقًا.</p>',
                ],
            ],
            [
                'category' => 3, // Adventures
                'published_days_ago' => 7,
                'en' => [
                    'title' => 'Safari Adventures: Tiger and Nature Reserves in Africa',
                    'excerpt' => 'Embark on an unforgettable safari adventure through Africa\'s most spectacular wildlife reserves and national parks.',
                    'content' => '<p>Africa\'s wildlife reserves offer some of the most thrilling safari experiences in the world. From the vast savannas of the Serengeti to the lush wetlands of the Okavango Delta, these protected areas are home to incredible biodiversity.</p><p>Experience the majesty of lions, elephants, rhinos, and countless other species in their natural habitats. Professional guides ensure safe, respectful wildlife viewing while sharing their deep knowledge of animal behavior and conservation efforts.</p>',
                ],
                'ar' => [
                    'title' => 'مغامرات السفاري: النمور ومحميات الطبيعة في أفريقيا',
                    'excerpt' => 'انطلق في مغامرة سفاري لا تُنسى عبر أكثر محميات الحياة البرية والمتنزهات الوطنية روعة في أفريقيا.',
                    'content' => '<p>تقدم محميات الحياة البرية في أفريقيا بعضًا من أكثر تجارب السفاري إثارة في العالم. من السافانا الشاسعة في سيرينجيتي إلى الأراضي الرطبة الخصبة في دلتا أوكافانجو.</p>',
                ],
            ],
            [
                'category' => 0, // Destinations
                'published_days_ago' => 10,
                'en' => [
                    'title' => '10 Famous Deserts of the World',
                    'excerpt' => 'Explore the world\'s most famous deserts, from the endless dunes of the Sahara to the otherworldly landscapes of the Atacama.',
                    'content' => '<p>Deserts cover about one-third of Earth\'s land surface and are home to unique ecosystems, stunning landscapes, and fascinating cultures. These arid regions offer travelers unforgettable experiences and breathtaking natural beauty.</p><p>From the towering sand dunes to vast salt flats, ancient rock formations to star-filled night skies, the world\'s famous deserts showcase nature\'s incredible diversity and resilience.</p>',
                ],
                'ar' => [
                    'title' => '10 صحاري شهيرة في العالم',
                    'excerpt' => 'استكشف أشهر الصحاري في العالم، من الكثبان الرملية اللامتناهية في الصحراء الكبرى إلى المناظر الطبيعية الأخرى في أتاكاما.',
                    'content' => '<p>تغطي الصحاري حوالي ثلث سطح الأرض وهي موطن لنظم بيئية فريدة ومناظر طبيعية مذهلة وثقافات رائعة.</p>',
                ],
            ],
            [
                'category' => 2, // Food & Culture
                'published_days_ago' => 12,
                'en' => [
                    'title' => '12 Finger Licking Foodie Tours Around the World',
                    'excerpt' => 'Discover the world\'s best culinary tours and food experiences, from street food in Bangkok to wine tastings in Tuscany.',
                    'content' => '<p>Food is one of the most important aspects of any culture, and what better way to explore a destination than through its cuisine? Foodie tours offer travelers the opportunity to taste authentic local dishes, learn cooking techniques, and discover hidden culinary gems.</p><p>From bustling food markets to Michelin-starred restaurants, these culinary adventures will tantalize your taste buds and create lasting memories.</p>',
                ],
                'ar' => [
                    'title' => '12 جولة طعام لذيذة حول العالم',
                    'excerpt' => 'اكتشف أفضل جولات الطهي وتجارب الطعام في العالم، من طعام الشارع في بانكوك إلى تذوق النبيذ في توسكانا.',
                    'content' => '<p>الطعام هو أحد أهم جوانب أي ثقافة، وما هي أفضل طريقة لاستكشاف وجهة من خلال مطبخها؟</p>',
                ],
            ],
            [
                'category' => 1, // Travel Tips
                'published_days_ago' => 15,
                'en' => [
                    'title' => 'Essential Travel Tips for First-Time International Travelers',
                    'excerpt' => 'Everything you need to know before embarking on your first international adventure, from passports to packing.',
                    'content' => '<p>Planning your first international trip can be both exciting and overwhelming. From obtaining the right travel documents to understanding cultural differences, there\'s a lot to consider.</p><p>This comprehensive guide covers all the essential tips and tricks to ensure your first international journey is smooth, safe, and unforgettable.</p>',
                ],
                'ar' => [
                    'title' => 'نصائح سفر أساسية للمسافرين الدوليين لأول مرة',
                    'excerpt' => 'كل ما تحتاج لمعرفته قبل الشروع في مغامرتك الدولية الأولى، من جوازات السفر إلى التعبئة.',
                    'content' => '<p>يمكن أن يكون التخطيط لرحلتك الدولية الأولى مثيرًا وساحقًا في نفس الوقت.</p>',
                ],
            ],
            [
                'category' => 3, // Adventures
                'published_days_ago' => 20,
                'en' => [
                    'title' => 'Trekking the Himalayas: A Complete Guide',
                    'excerpt' => 'Everything you need to know about trekking in the world\'s highest mountain range, from beginner trails to expert expeditions.',
                    'content' => '<p>The Himalayas offer some of the most spectacular trekking experiences on Earth. Whether you\'re a beginner looking for a gentle introduction to mountain trekking or an experienced adventurer seeking challenging high-altitude routes, the Himalayas have trails for every level.</p>',
                ],
                'ar' => [
                    'title' => 'رحلة في جبال الهيملايا: دليل كامل',
                    'excerpt' => 'كل ما تحتاج لمعرفته حول الرحلات في أعلى سلسلة جبال في العالم.',
                    'content' => '<p>توفر جبال الهيمالايا بعضًا من أكثر تجارب الرحلات الجبلية إثارة على وجه الأرض.</p>',
                ],
            ],
            [
                'category' => 0, // Destinations
                'published_days_ago' => 25,
                'en' => [
                    'title' => 'Hidden Beaches of the Mediterranean',
                    'excerpt' => 'Discover secluded coves and pristine beaches away from the tourist crowds in the Mediterranean.',
                    'content' => '<p>While popular Mediterranean beaches attract millions of visitors each year, the region still holds countless hidden gems waiting to be discovered. These secluded beaches offer crystal-clear waters, stunning natural beauty, and peaceful atmospheres.</p>',
                ],
                'ar' => [
                    'title' => 'شواطئ مخفية في البحر الأبيض المتوسط',
                    'excerpt' => 'اكتشف الخلجان المنعزلة والشواطئ النقية بعيدًا عن حشود السياح في البحر الأبيض المتوسط.',
                    'content' => '<p>بينما تجذب شواطئ البحر الأبيض المتوسط الشهيرة ملايين الزوار كل عام، لا تزال المنطقة تحتوي على جواهر مخفية لا حصر لها تنتظر الاكتشاف.</p>',
                ],
            ],
        ];

        foreach ($posts as $postData) {
            $post = BlogPost::create([
                'category_id' => $createdCategories[$postData['category']]->id,
                'author_id' => $author->id,
                'status' => 'published',
                'published_at' => now()->subDays($postData['published_days_ago']),
            ]);

            foreach (['en', 'ar'] as $locale) {
                $post->translations()->create([
                    'locale' => $locale,
                    'title' => $postData[$locale]['title'],
                    'slug' => Str::slug($postData[$locale]['title']),
                    'excerpt' => $postData[$locale]['excerpt'],
                    'content' => $postData[$locale]['content'],
                    'seo_title' => $postData[$locale]['title'],
                    'seo_description' => $postData[$locale]['excerpt'],
                ]);
            }
        }

        $this->command->info('Blog seeder completed successfully!');
        $this->command->info('Created ' . count($createdCategories) . ' categories and ' . count($posts) . ' blog posts.');
    }
}
