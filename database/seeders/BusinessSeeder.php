<?php

namespace Database\Seeders;

use App\Models\Business;
use Illuminate\Database\Seeder;

class BusinessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment() == 'production') {
            Business::factory()->count(1)->create();
        } else {
            Business::factory()->count(5)->create();
        }
    }
}
