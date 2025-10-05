<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsTableSeeder extends Seeder
{
    public function run(): void
    {
        Setting::set('logo_normal', 'assets/logo/logo.png');
        Setting::set('logo_dark', 'assets/logo/dark_logo.png');
        Setting::set('logo_mini', 'assets/logo/mini_logo.png');
        Setting::set('logo_dark_mini', 'assets/logo/mini_logo.png');
    }
}