<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bike;

class BikeSeeder extends Seeder
{
    public function run()
    {
        Bike::factory()->count(10)->create();
    }
}