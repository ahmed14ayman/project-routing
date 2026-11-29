<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    // use withoutModelEvents; // __MODEL_EVENTS__ 
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            'user_id' => 1,
            'title' => fake()->realTextBetween(10, 20),
            'content' => fake()->realTextBetween(500, 1000),

        ]);

       
    }
}
