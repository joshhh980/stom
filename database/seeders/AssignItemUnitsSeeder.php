<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AssignItemUnitsSeeder extends Seeder
{
    public function run(): void
    {
        Item::query()->chunkById(100, function ($items) {
            foreach ($items as $item) {
                if (filled($item->unit)) {
                    continue;
                }

                $text = $item->name . ' ' . $item->description;
                $unit = match (true) {
                    Str::contains($text, 'bottle', true) => 'Bottle',
                    Str::contains($text, 'tablet', true) => 'Tablet',
                    default => null,
                };

                if ($unit !== null) {
                    $item->unit = $unit;
                    $item->save();
                }
            }
        });
    }
}
