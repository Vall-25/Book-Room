<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Memasukkan data contoh langsung ke database
        RoomType::create([
            'name' => 'Standard Room',
            'description' => 'Kamar minimalis cocok untuk backpacker.',
            'price_per_night' => 350000,
            'capacity' => 2
        ]);

        RoomType::create([
            'name' => 'Deluxe Room',
            'description' => 'Kamar luas dengan fasilitas lengkap dan AC.',
            'price_per_night' => 650000,
            'capacity' => 2
        ]);
    }
}