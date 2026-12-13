<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Warehouse::factory()->count(5)->create()->each(function ($warehouse) {
            CostCenter::create([
                'business_id'          => 1,
                'created_by_id'        => 1,
                'cost_centerable_id'   => $warehouse->id,
                'cost_centerable_type' => 'App\\Models\\Warehouse'
            ]);
        });
    }
}
