<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Like;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Like>
 */
class LikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'item_id' => Item::factory(),
                'customer_id' => Customer::factory(),
        ];
    }
}
