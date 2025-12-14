<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates sample products/spare parts.
     */
    public function run(): void
    {
        // Get category IDs
        $oliCategory = Category::where('name', 'Oli / Lubricant')->first();
        $banCategory = Category::where('name', 'Ban & Velg')->first();
        $busiCategory = Category::where('name', 'Busi')->first();
        $rantaiCategory = Category::where('name', 'Rantai & Gear')->first();
        $remCategory = Category::where('name', 'Rem')->first();

        $products = [
            // Oli products
            [
                'category_id' => $oliCategory->id,
                'name' => 'Oli Yamalube 10W-40 0.8L',
                'sku' => 'OLI-YML-001',
                'stock_quantity' => 50,
                'buy_price' => 45000,
                'sell_price' => 55000,
                'min_stock' => 10,
            ],
            [
                'category_id' => $oliCategory->id,
                'name' => 'Oli AHM MPX2 0.8L',
                'sku' => 'OLI-AHM-001',
                'stock_quantity' => 40,
                'buy_price' => 42000,
                'sell_price' => 52000,
                'min_stock' => 10,
            ],
            [
                'category_id' => $oliCategory->id,
                'name' => 'Oli Federal Matic 0.8L',
                'sku' => 'OLI-FED-001',
                'stock_quantity' => 30,
                'buy_price' => 35000,
                'sell_price' => 45000,
                'min_stock' => 10,
            ],
            // Ban products
            [
                'category_id' => $banCategory->id,
                'name' => 'Ban IRC 70/90-14',
                'sku' => 'BAN-IRC-001',
                'stock_quantity' => 15,
                'buy_price' => 85000,
                'sell_price' => 110000,
                'min_stock' => 5,
            ],
            [
                'category_id' => $banCategory->id,
                'name' => 'Ban Michelin 80/90-14',
                'sku' => 'BAN-MCL-001',
                'stock_quantity' => 10,
                'buy_price' => 150000,
                'sell_price' => 195000,
                'min_stock' => 3,
            ],
            // Busi products
            [
                'category_id' => $busiCategory->id,
                'name' => 'Busi NGK Standard',
                'sku' => 'BSI-NGK-001',
                'stock_quantity' => 100,
                'buy_price' => 15000,
                'sell_price' => 25000,
                'min_stock' => 20,
            ],
            [
                'category_id' => $busiCategory->id,
                'name' => 'Busi Denso Iridium',
                'sku' => 'BSI-DNS-001',
                'stock_quantity' => 30,
                'buy_price' => 65000,
                'sell_price' => 85000,
                'min_stock' => 5,
            ],
            // Rantai products
            [
                'category_id' => $rantaiCategory->id,
                'name' => 'Rantai Motor SSS 428H',
                'sku' => 'RTI-SSS-001',
                'stock_quantity' => 20,
                'buy_price' => 75000,
                'sell_price' => 95000,
                'min_stock' => 5,
            ],
            [
                'category_id' => $rantaiCategory->id,
                'name' => 'Gear Set Supra 14/35',
                'sku' => 'GRS-SPR-001',
                'stock_quantity' => 10,
                'buy_price' => 120000,
                'sell_price' => 150000,
                'min_stock' => 3,
            ],
            // Rem products
            [
                'category_id' => $remCategory->id,
                'name' => 'Kampas Rem Depan Vario',
                'sku' => 'REM-VRD-001',
                'stock_quantity' => 25,
                'buy_price' => 25000,
                'sell_price' => 35000,
                'min_stock' => 5,
            ],
            [
                'category_id' => $remCategory->id,
                'name' => 'Kampas Rem Belakang Beat',
                'sku' => 'REM-BTB-001',
                'stock_quantity' => 25,
                'buy_price' => 20000,
                'sell_price' => 30000,
                'min_stock' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, ['is_active' => true]));
        }
    }
}
