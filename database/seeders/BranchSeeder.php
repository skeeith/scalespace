<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\CostCenter;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Branch::factory()->count(5)->create()->each(function ($branch) {
            CostCenter::create([
                'business_id'          => 1,
                'created_by_id'        => 1,
                'cost_centerable_id'   => $branch->id,
                'cost_centerable_type' => 'App\\Models\\Branch',
            ]);
        });
    }
}
