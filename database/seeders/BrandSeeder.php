<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::create([
            'name' => 'Bravo Motor',
            'logo' => 'brands/bravo.png',
            'description' => 'Brand motor performa tinggi buatan Indonesia'
        ]);
    }
}
