<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->text(10),
            'description'=>$this->faker->text(50),
            'start_day'=>$this->faker->dateTimeBetween('-3 years','-1 week'),
            'end_day'=>$this->faker->dateTimeBetween('-1 years','+8 week')
            
            
        ];
    }
}
