<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori untuk relasi
        $engine = Category::where('name', 'Engine Parts')->first();
        $filter = Category::where('name', 'Filters & Maintenance')->first();
        $hyd = Category::where('name', 'Hydraulic System')->first();

        // Data Contoh Suku Cadang (Standard Heavy Equipment)
        $data = [
            [
                'part_number' => 'UT-FLTR-001',
                'name'        => 'Fuel Filter Komatsu PC200',
                'category_id' => $filter->id,
                'stock'       => 50,
                'min_stock'   => 10,
                'unit'        => 'Pcs',
                'location'    => 'A-101'
            ],
            [
                'part_number' => 'UT-ENG-882',
                'name'        => 'Piston Ring Set QSK23',
                'category_id' => $engine->id,
                'stock'       => 4,
                'min_stock'   => 5, // Ini akan memicu alert warna merah di dashboard
                'unit'        => 'Set',
                'location'    => 'B-202'
            ],
            [
                'part_number' => 'UT-HYD-551',
                'name'        => 'Hydraulic Pump Main Valve',
                'category_id' => $hyd->id,
                'stock'       => 12,
                'min_stock'   => 2,
                'unit'        => 'Unit',
                'location'    => 'C-005'
            ]
        ];

        foreach ($data as $item) {
            Item::create($item);
        }
    }
}