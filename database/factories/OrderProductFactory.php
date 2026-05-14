<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class OrderProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        
          'order_id' => 1,
          'product_id' => 1,
          'price' => fake()->randomDigit(),
          'amount' => $this->faker->numberBetween(1, 5), // 👈 THÊM DÒNG NÀY
        ];
    }
}
