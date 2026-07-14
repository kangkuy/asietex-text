<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $unit = ['Meter', 'Yard', 'Roll', 'Kg', 'Pcs'];

        foreach($unit as $x){
            Unit::create(['name' => $x]);
        }
    }
}
