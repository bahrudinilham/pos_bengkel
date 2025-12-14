<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates sample services.
     */
    public function run(): void
    {
        // Get category IDs
        $rutinCategory = Category::where('name', 'Servis Rutin')->first();
        $mesinCategory = Category::where('name', 'Perbaikan Mesin')->first();
        $tuneUpCategory = Category::where('name', 'Tune Up')->first();
        $cuciCategory = Category::where('name', 'Cuci & Salon')->first();

        $services = [
            // Servis Rutin
            [
                'category_id' => $rutinCategory->id,
                'name' => 'Ganti Oli',
                'price' => 15000,
                'estimated_duration' => 15,
            ],
            [
                'category_id' => $rutinCategory->id,
                'name' => 'Servis Ringan',
                'price' => 35000,
                'estimated_duration' => 30,
            ],
            [
                'category_id' => $rutinCategory->id,
                'name' => 'Ganti Busi',
                'price' => 10000,
                'estimated_duration' => 10,
            ],
            // Tune Up
            [
                'category_id' => $tuneUpCategory->id,
                'name' => 'Tune Up Standar',
                'price' => 75000,
                'estimated_duration' => 60,
            ],
            [
                'category_id' => $tuneUpCategory->id,
                'name' => 'Tune Up Full',
                'price' => 150000,
                'estimated_duration' => 120,
            ],
            // Perbaikan Mesin
            [
                'category_id' => $mesinCategory->id,
                'name' => 'Bongkar Mesin',
                'price' => 300000,
                'estimated_duration' => 240,
            ],
            [
                'category_id' => $mesinCategory->id,
                'name' => 'Ganti Piston',
                'price' => 150000,
                'estimated_duration' => 180,
            ],
            [
                'category_id' => $mesinCategory->id,
                'name' => 'Setel Klep',
                'price' => 50000,
                'estimated_duration' => 45,
            ],
            // Cuci & Salon
            [
                'category_id' => $cuciCategory->id,
                'name' => 'Cuci Motor',
                'price' => 15000,
                'estimated_duration' => 20,
            ],
            [
                'category_id' => $cuciCategory->id,
                'name' => 'Cuci Salon Motor',
                'price' => 50000,
                'estimated_duration' => 60,
            ],
        ];

        foreach ($services as $service) {
            Service::create(array_merge($service, ['is_active' => true]));
        }
    }
}
