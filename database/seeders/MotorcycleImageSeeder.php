<?php

namespace Database\Seeders;

use App\Models\Motorcycle;
use App\Models\MotorcycleImage;
use Illuminate\Database\Seeder;

class MotorcycleImageSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 1 primary image untuk setiap motor dari thumbnail-nya
        Motorcycle::all()->each(function ($motorcycle) {
            if ($motorcycle->thumbnail) {
                MotorcycleImage::create([
                    'motorcycle_id' => $motorcycle->id,
                    'image_path'    => $motorcycle->thumbnail,
                    'is_primary'    => true,
                ]);
            }
        });
    }
}
