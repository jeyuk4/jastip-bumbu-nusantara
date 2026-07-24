<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create(['nama_bumbu' => 'Bumbu Rendang Padang Instan', 'harga' => 15000, 'berat_gram' => 200]);
        Product::create(['nama_bumbu' => 'Bumbu Rawon Instan Jawa Timur', 'harga' => 14000, 'berat_gram' => 180]);
        Product::create(['nama_bumbu' => 'Bumbu Sambal Goreng Ati Instan', 'harga' => 12000, 'berat_gram' => 150]);
    }
}