<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ColorItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = json_decode(
            file_get_contents(database_path('seeders/data/result/data.json')),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('color_items')->upsert(
                $chunk,
                ['id'], // must be a primary/unique key
                ['color_name', 'image_hash', 'image_path', 'r', 'g', 'b', 'hex', 'is_active']
            );
        }
    }
}
