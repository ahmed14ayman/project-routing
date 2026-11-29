<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-3 years','-1 week');
        return [
            'number' => $this->faker->numberBetween(20,150),
            'total_items' => $this->faker->numberBetween(1,9),
            'status' =>$this->faker->boolean(),
            'created_at' => $date,
            'updated_at' => $date,


        ];
    }
}
