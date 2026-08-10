<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {

        $defaults = [
            'site_name' =>  'Smart Institute',
            'site_phone' =>  '01700000000',
            'site_email' => 'hello@smartinstitutebd.online',
            'site_address' => 'House 12, Road 5, Dhanmondi, Dhaka 1205',
            'site_logo' =>  '',
            'site_favicon' => '',
            'site_description' => 'An NSDA accredited training provider delivering skills development programs across Bangladesh.',
            'copyright_text' => '©  All rights reserved 2026 Smart Institute',
        ];

        foreach ($defaults as $name => $value) {
            Setting::updateOrCreate(['name' => $name], ['value' => (string) $value]);
        }
    }
}
