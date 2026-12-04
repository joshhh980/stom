<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Tablet', 'Bottle'] as $name) {
            Unit::updateOrCreate(
                ['name' => $name],
                ['status' => 1]
            );
        }
    }
}
