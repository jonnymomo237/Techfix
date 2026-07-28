<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Plumbing', 'slug' => 'plumbing', 'icon' => 'bi-droplet-fill', 'description' => 'Water pipes, taps, drainage & sanitation'],
            ['name' => 'Electrical', 'slug' => 'electrical', 'icon' => 'bi-lightning-fill', 'description' => 'Wiring, installations, generators & appliances'],
            ['name' => 'Air Conditioning', 'slug' => 'air-conditioning', 'icon' => 'bi-wind', 'description' => 'AC installation, repair & maintenance'],
            ['name' => 'Carpentry', 'slug' => 'carpentry', 'icon' => 'bi-tools', 'description' => 'Furniture, doors, windows & woodwork'],
            ['name' => 'Painting', 'slug' => 'painting', 'icon' => 'bi-brush-fill', 'description' => 'Interior & exterior painting'],
            ['name' => 'Masonry', 'slug' => 'masonry', 'icon' => 'bi-bricks', 'description' => 'Construction, tiles & concrete work'],
            ['name' => 'Solar Energy', 'slug' => 'solar-energy', 'icon' => 'bi-sun-fill', 'description' => 'Solar panel installation & maintenance'],
            ['name' => 'Electronics Repair', 'slug' => 'electronics-repair', 'icon' => 'bi-cpu-fill', 'description' => 'Phones, TVs, computers & appliances'],
            ['name' => 'Cleaning', 'slug' => 'cleaning', 'icon' => 'bi-house-check-fill', 'description' => 'Home & office deep cleaning'],
            ['name' => 'Security Systems', 'slug' => 'security-systems', 'icon' => 'bi-shield-fill-check', 'description' => 'CCTV, alarms & access control'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
