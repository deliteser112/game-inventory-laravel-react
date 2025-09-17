<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'     => $this->faker->unique()->words(2, true),
            'type'     => $this->faker->randomElement(['weapon','armor','consumable','misc']),
            'rarity'   => $this->faker->randomElement(['common','uncommon','rare','epic','legendary']),
            'quantity' => $this->faker->numberBetween(0, 50),
        ];
    }
}
