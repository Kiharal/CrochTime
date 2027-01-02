<?php

namespace Database\Factories;

use App\Models\Item;
use Unsplash\HttpClient;
use Unsplash\Search;
use App\Models\User;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    private static int $pages = 1;

    public function definition(): array
    {
        HttpClient::init([
            'applicationId' => config('services.unsplash.access'),
            'secret' => config('services.unsplash.secret'),
            'callback' => 'callback',
            'utmSource' => config('services.unsplash.app_name'),
        ]);

        
        $pages = ++static::$pages;
        $result = Search::photos('crochet', $pages, 1, 'landscape')->getResults();
        
        return [
            'user_id' => User::factory(),
            'description' => fake()->text(500),
            'price' => 10000,
            'image_path' => $result[0]['urls']['small'],
            'item_name' => $this->faker->word,
            'category_id' => random_int(1, 20),
            'like_count' => 999,
            'is_active' => true,
        ];
    }
    public function barbItems($image, $item, $category,$desc, $user): static
    {
        return $this->for($user)->state(fn (array $attributes) => [
            'description' => $desc,
            'price' => random_int(800, 10000),
            'image_path' => Storage::disk('public')->putFileAs('posts/',
                new File(database_path("seeders/data/barb/$image")), 
                basename($image)),
            'item_name' => $item,
            'category_id' => $category,
            'like_count' => 0,
            'is_active' => true,
        ]);
    }

}
