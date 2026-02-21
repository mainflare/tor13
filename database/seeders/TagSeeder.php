<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'ancient',
            'culture',
            'history',
            'adventure',
            'luxury',
            'budget',
            'family-friendly',
            'romantic',
            'solo-travel',
            'group-tour',
            'private-tour',
            'guided',
            'self-guided',
            'photography',
            'unesco',
            'heritage',
            'religious',
            'spiritual',
            'desert',
            'mountain',
            'beach',
            'city',
            'countryside',
            'archaeological',
            'museum',
            'palace',
            'temple',
            'mosque',
            'church',
            'monument',
            'natural-wonder',
            'wildlife',
            'safari',
            'camel-riding',
            'hot-air-balloon',
            'scenic',
            'panoramic',
            'sunset',
            'sunrise',
            'overnight',
            'multi-day',
            'full-day',
            'half-day',
            'walking-tour',
            'bus-tour',
            'boat-tour',
            'trekking',
            'hiking',
            'climbing',
            'extreme-sports',
            'cultural-immersion',
            'local-experience',
            'food-tour',
            'shopping',
            'nightlife',
            'entertainment',
        ];

        foreach ($tags as $tag) {
            Tag::create(['slug' => $tag]);
        }
    }
}
