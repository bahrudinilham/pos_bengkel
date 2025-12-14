<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use Illuminate\Database\Seeder;

class MechanicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates sample mechanics.
     */
    public function run(): void
    {
        $mechanics = [
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 123',
                'commission_rate' => 10.00,
                'is_active' => true,
            ],
            [
                'name' => 'Agus Prasetyo',
                'phone' => '081234567891',
                'address' => 'Jl. Sudirman No. 45',
                'commission_rate' => 10.00,
                'is_active' => true,
            ],
            [
                'name' => 'Dedi Kurniawan',
                'phone' => '081234567892',
                'address' => 'Jl. Gatot Subroto No. 67',
                'commission_rate' => 8.00,
                'is_active' => true,
            ],
        ];

        foreach ($mechanics as $mechanic) {
            Mechanic::create($mechanic);
        }
    }
}
