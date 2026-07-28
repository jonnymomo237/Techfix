<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        /* ── Admin (unique – only one allowed) ───────────── */
        if (!User::adminExists()) {
            User::create([
                'first_name'  => 'Jordan',
                'last_name'   => 'Dongmo',
                'name'        => 'Jordan Dongmo',
                'email'       => 'jordandongmo93@gmail.com',
                'phone'       => '+237 652 801 865',
                'password'    => Hash::make('Admin@TechFix2024'),
                'role'        => 'admin',
                'city'        => 'Bafoussam',
                'is_verified' => true,
            ]);
            $this->command->info('✅ Admin created: jordandongmo93@gmail.com / Admin@TechFix2024');
        } else {
            $this->command->warn('⚠️  Admin already exists — skipped.');
        }

        /* ── Service Categories ───────────────────────────── */
        $categories = [
            ['name'=>'Plumbing',          'slug'=>'plumbing',          'icon'=>'bi-droplet-fill',       'description'=>'Water pipes, taps, drainage & sanitation'],
            ['name'=>'Electrical',        'slug'=>'electrical',        'icon'=>'bi-lightning-fill',     'description'=>'Wiring, installations, generators & appliances'],
            ['name'=>'Air Conditioning',  'slug'=>'air-conditioning',  'icon'=>'bi-wind',               'description'=>'AC installation, repair & maintenance'],
            ['name'=>'Carpentry',         'slug'=>'carpentry',         'icon'=>'bi-tools',              'description'=>'Furniture, doors, windows & woodwork'],
            ['name'=>'Painting',          'slug'=>'painting',          'icon'=>'bi-brush-fill',         'description'=>'Interior & exterior painting'],
            ['name'=>'Masonry',           'slug'=>'masonry',           'icon'=>'bi-bricks',             'description'=>'Construction, tiles & concrete work'],
            ['name'=>'Solar Energy',      'slug'=>'solar-energy',      'icon'=>'bi-sun-fill',           'description'=>'Solar panel installation & maintenance'],
            ['name'=>'Electronics Repair','slug'=>'electronics-repair','icon'=>'bi-cpu-fill',           'description'=>'Phones, TVs, computers & appliances'],
            ['name'=>'Cleaning',          'slug'=>'cleaning',          'icon'=>'bi-house-check-fill',   'description'=>'Home & office deep cleaning'],
            ['name'=>'Security Systems',  'slug'=>'security-systems',  'icon'=>'bi-shield-fill-check',  'description'=>'CCTV, alarms & access control'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
        $this->command->info('✅ ' . count($categories) . ' categories seeded.');
    }
}
