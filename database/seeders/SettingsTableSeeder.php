<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('settings')->insert([
            'key' => 'site_name',
            'value' => 'FutureStarr',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
