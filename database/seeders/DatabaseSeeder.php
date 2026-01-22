<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Item;
use App\Models\StockLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin (Rafi Algihari)
        $user = User::create([
            'name' => 'Rafi Algihari',
            'email' => 'admin@elitetrack.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin' // Sesuai migration add_role
        ]);

        // 2. Buat Dummy Category (Sesuai ide awal alat berat)
        $catIds = [];
        $categories = ['Engine Parts', 'Hydraulic System', 'Filters & Maintenance'];
        foreach ($categories as $cat) {
            $catIds[] = DB::table('categories')->insertGetId([
                'name' => $cat,
                'slug' => Str::slug($cat),
                'created_at' => now(), 'updated_at' => now()
            ]);
        }

        // 3. Buat Dummy Supplier
        $supId = DB::table('suppliers')->insertGetId([
            'name' => 'United Tractors Logistics',
            'email' => 'logistics@unitedtractors.com',
            'phone' => '021-4605959',
            'address' => 'Jl. Raya Bekasi Km. 22, Cakung, Jakarta Timur',
            'created_at' => now(), 'updated_at' => now()
        ]);

        // 4. Buat Dummy Items (Suku Cadang)
        $items = [
            ['part_number' => 'UT-FLTR-001', 'name' => 'Fuel Filter PC200', 'category_id' => $catIds[2], 'stock' => 50, 'min_stock' => 10, 'location' => 'A-101'],
            ['part_number' => 'UT-ENG-882', 'name' => 'Piston Ring Set QSK23', 'category_id' => $catIds[0], 'stock' => 4, 'min_stock' => 5, 'location' => 'B-202'], // Alert Kritis
            ['part_number' => 'UT-HYD-551', 'name' => 'Hydraulic Pump Valve', 'category_id' => $catIds[1], 'stock' => 12, 'min_stock' => 5, 'location' => 'C-005'],
        ];

        foreach ($items as $itemData) {
            $item = Item::create($itemData);

            // 5. Buat Log Mutasi (Untuk Grafik Analytics)
            for ($i = 0; $i < 10; $i++) {
                StockLog::create([
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'type' => $i % 2 == 0 ? 'in' : 'out',
                    'quantity' => rand(1, 10),
                    'created_at' => now()->subDays(rand(0, 6))
                ]);
            }
        }
    }
}