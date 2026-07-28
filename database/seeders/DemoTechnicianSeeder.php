<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoTechnicianSeeder extends Seeder
{
    public function run(): void
    {
        $plumbing = Category::where('slug', 'plumbing')->first();
        $electrical = Category::where('slug', 'electrical')->first();

        if (!$plumbing || !$electrical) {
            return;
        }

        $technicians = [
            [
                'name' => 'Jean-Pierre Nkoudou',
                'email' => 'jp.plumber@techfix.cm',
                'phone' => '+237 677 123 456',
                'city' => 'Douala',
                'bio' => 'Licensed plumber with 8 years experience. Specializing in residential repairs.',
                'skills' => 'Plumbing, Pipe fitting, Drainage',
                'experience' => 8,
                'services' => [
                    ['category' => $plumbing, 'title' => 'Pipe Leak Repair', 'price' => 15000, 'duration' => 90],
                    ['category' => $plumbing, 'title' => 'Bathroom Installation', 'price' => 45000, 'duration' => 240],
                ],
            ],
            [
                'name' => 'Marie Tchinda',
                'email' => 'marie.electric@techfix.cm',
                'phone' => '+237 699 234 567',
                'city' => 'Yaoundé',
                'bio' => 'Certified electrician for homes and small businesses across Yaoundé.',
                'skills' => 'Electrical wiring, Solar, Generators',
                'experience' => 6,
                'services' => [
                    ['category' => $electrical, 'title' => 'Electrical Wiring', 'price' => 25000, 'duration' => 120],
                    ['category' => $electrical, 'title' => 'Generator Installation', 'price' => 75000, 'duration' => 180],
                ],
            ],
            [
                'name' => 'Samuel Fotsing',
                'email' => 'samuel.fix@techfix.cm',
                'phone' => '+237 652 345 678',
                'city' => 'Bafoussam',
                'bio' => 'Multi-skilled technician covering plumbing and general home repairs.',
                'skills' => 'Plumbing, Carpentry, Painting',
                'experience' => 10,
                'services' => [
                    ['category' => $plumbing, 'title' => 'Emergency Plumbing', 'price' => 20000, 'duration' => 60],
                ],
            ],
        ];

        foreach ($technicians as $data) {
            $services = $data['services'];
            unset($data['services']);

            $tech = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'    => Hash::make('password123'),
                    'role'        => 'technician',
                    'is_verified' => true,
                ])
            );

            foreach ($services as $svc) {
                Service::firstOrCreate(
                    [
                        'technician_id' => $tech->id,
                        'title'         => $svc['title'],
                    ],
                    [
                        'category_id' => $svc['category']->id,
                        'description' => 'Professional ' . strtolower($svc['title']) . ' service.',
                        'price'       => $svc['price'],
                        'duration'    => $svc['duration'],
                        'is_active'   => true,
                    ]
                );
            }
        }
    }
}
