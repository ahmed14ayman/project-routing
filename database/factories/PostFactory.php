<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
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
            'title' => fake()->realTextBetween(10, 20),
            'content' => fake()->realTextBetween(500, 1000),
            'created_at' => $date,
            'updated_at' => $date,
            'views' => $this->faker->numberBetween(0,100),
            'likes' => $this->faker->numberBetween(0,20),
            'dislikes' => $this->faker->numberBetween(0,20),
            'metadata' => ['author'=> 'John Doe', 'tags' => ['laravel','php 8']]
    
        ];
    }
}
