<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('packages')->insert([
            [
                'name' => 'Quick Rinse',
                'description' => 'Exterior wash + wipe-down of body, windows, and mirrors.',
                'price' => 120.00,
                'estimated_time' => '20-30 min',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Standard Shine',
                'description' => 'Exterior wash + wheel clean + window polish.',
                'price' => 180.00,
                'estimated_time' => '40-45 min',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Interior Refresh',
                'description' => 'Vacuum seats/mats/carpets + wipe dashboard/doors/cupholders + deodorize interior.',
                'price' => 220.00,
                'estimated_time' => '45-60 min',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Complete Care',
                'description' => 'Exterior wash, wheel & tyre shine, window polish, full vacuum, dashboard wipe, deodorizer.',
                'price' => 350.00,
                'estimated_time' => '1-1.5 hrs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Premium Detail',
                'description' => 'Everything in Complete Care + wax polish, deep carpet clean, leather treatment (if applicable).',
                'price' => 650.00,
                'estimated_time' => '2-3 hrs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
