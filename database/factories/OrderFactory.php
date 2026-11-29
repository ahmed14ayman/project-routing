<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => $this->faker->numberBetween(20,150),
            'total_amount' => $this->faker->randomFloat($scale=2, $min = 100, $max =1000),
            'date' => $this->faker->dateTimeBetween('-8 weeks','-1 week'),
            'status' => $this->faker->boolean() ,
        ];
    }
}
