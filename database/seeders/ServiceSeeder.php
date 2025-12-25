<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Haircut',
                'description' => 'Professional haircut with precision styling',
                'price' => 15.00,
                'image_url' => 'https://images.unsplash.com/photo-1614284440664-0b7087bc9ecf?auto=format&fit=crop&w=800&q=80',
                'duration' => 30,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Beard Trim',
                'description' => 'Expert beard trimming and shaping',
                'price' => 10.00,
                'image_url' => 'https://images.unsplash.com/photo-1604537529428-fc1f4f846efb?auto=format&fit=crop&w=800&q=80',
                'duration' => 20,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Full Groom',
                'description' => 'Complete grooming experience - haircut and beard trim',
                'price' => 25.00,
                'image_url' => 'https://images.unsplash.com/photo-1614285181242-847a44d9df5b?auto=format&fit=crop&w=800&q=80',
                'duration' => 45,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
