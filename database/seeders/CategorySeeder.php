<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates default categories for products and services.
     */
    public function run(): void
    {
        // Product categories
        $productCategories = [
            'Oli / Lubricant',
            'Ban & Velg',
            'Mesin',
            'Elektrikal',
            'Body & Frame',
            'Aksesoris',
            'Busi',
            'Rantai & Gear',
            'Rem',
            'Lainnya',
        ];

        foreach ($productCategories as $name) {
            Category::create([
                'name' => $name,
                'type' => 'product',
            ]);
        }

        // Service categories
        $serviceCategories = [
            'Servis Rutin',
            'Perbaikan Mesin',
            'Perbaikan Elektrikal',
            'Tune Up',
            'Perbaikan Body',
            'Cuci & Salon',
            'Lainnya',
        ];

        foreach ($serviceCategories as $name) {
            Category::create([
                'name' => $name,
                'type' => 'service',
            ]);
        }
    }
}
