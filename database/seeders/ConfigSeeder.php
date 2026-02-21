<?php

namespace Database\Seeders;

use App\Models\Config;
use Illuminate\Database\Seeder;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Config::create([
            'locale' => 'en',
            'name' => 'English',
            'direction' => 'ltr',
            'flag' => '🇬🇧',
        ]);

        Config::create([
            'locale' => 'ar',
            'name' => 'العربية',
            'direction' => 'rtl',
            'flag' => '🇪🇬',
        ]);
    }
}