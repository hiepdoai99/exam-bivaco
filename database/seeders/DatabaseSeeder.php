<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Order;
use App\Models\Branch;
use App\Models\Distributor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tạo 10 NPP gốc
        $rootDistributors = Distributor::factory(10)->create();

        // 2. Tạo NPP con
        $allDistributors = collect($rootDistributors);
        foreach ($rootDistributors as $root) {
            $children = Distributor::factory(rand(3, 5))->create();
            $allDistributors = $allDistributors->merge($children);
        }

        // 3. Tạo chi nhánh cho mỗi NPP (2–3 chi nhánh/người)
        $branches = collect();
        foreach ($allDistributors as $distributor) {
            $branches = $branches->merge(
                Branch::factory(rand(2, 3))->create([
                    'distributor_id' => $distributor->id,
                ])
            );
        }

        // 4. Tạo 100 đơn hàng: 50 đơn cá nhân, 50 đơn qua chi nhánh
        for ($i = 0; $i < 50; $i++) {
            $distributor = $allDistributors->random();

            Order::create([
                'distributor_id' => $distributor->id,
                'branch_id' => null, // đơn cá nhân
                'amount' => rand(1_000_000, 10_000_000),
                'created_at' => now()->subDays(rand(0, 180)),
                'updated_at' => now(),
            ]);
        }

        for ($i = 0; $i < 50; $i++) {
            $branch = $branches->random();

            Order::create([
                'distributor_id' => $branch->distributor_id,
                'branch_id' => $branch->id,
                'amount' => rand(1_000_000, 10_000_000),
                'created_at' => now()->subDays(rand(0, 180)),
                'updated_at' => now(),
            ]);
        }
    }
}
