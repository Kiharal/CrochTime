<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Like;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class barbItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->barb()->create();
        $rows = json_decode(
            file_get_contents(database_path('seeders/data/barb/posts.json')),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        foreach ($rows as $row) {
            Item::factory()
            ->barbItems($row['images'][0], $row['item'], $row['category'],$row['caption'], $user)
            ->create();
        }
    }
}
