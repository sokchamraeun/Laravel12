<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->text(20),
            "details" => $this->faker->text(70),
            "image" => null,
            "price" => $this->faker->randomFloat(2, 1, 100),
            "quantity" => $this->faker->numberBetween(1, 100),
            "created_at" => now(),
            "updated_at" => now(),
        ];
    }
}
