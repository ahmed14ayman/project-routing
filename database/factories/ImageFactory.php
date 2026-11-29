<?php

namespace Database\Factories;

use App\Models\Image;
// use App\Models\Post;
// use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // $imageable = $this->imageable();
        return [
            'url'=> $this->faker->imageUrl(),
            // 'imageable_id' => $imageable::factory(),
            // 'imageable_type' => $imageable

        ];
    }

//     public function imageable(){
//         return $this->faker->randomElement([
//             User::class,
//             Post::class
//         ]);
//     }
}
