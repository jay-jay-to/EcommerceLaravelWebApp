<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Smart LED Bulb (RGB)',
                'description' => 'WiFi enabled RGB LED bulb with app control and schedules.',
                'price' => 14.99,
                'image' => null,
                'features' => ['WiFi', 'RGB', 'App Control'],
            ],
            [
                'name' => 'Smart Security Camera',
                'description' => '1080p night vision camera with 2-way audio and motion alerts.',
                'price' => 59.99,
                'image' => null,
                'features' => ['1080p', 'Night Vision', 'Motion Alerts'],
            ],
            [
                'name' => 'Smart Door Sensor',
                'description' => 'Magnetic sensor for doors and windows, instant notifications.',
                'price' => 9.99,
                'image' => null,
                'features' => ['Battery', 'Magnetic', 'Push Notifications'],
            ],
        ];

        // Use updateOrCreate so seeding is idempotent and safe to re-run
        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
