<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Image;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Passport;
use App\Models\Post;
use App\Models\Project;
use App\Models\Role;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->_formatters(); // https://fakerphp.github.io/formatters/
        // return ; // to test formatters run php artisan db:seed 
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // User::factory()->count(3)->make(); // without saving to database
        // User::factory()->count(10)->create(); // with saving to database

        // $this->call([
        //     PostSeeder::class,
        // ]);
        $roles = Role::factory(5)->create(); 
        $tags = Tag::factory(5)->create();
        Video::factory(5)
        ->has(Comment::factory(4))
        ->create()
        ->each(function(Video $video){
            $video->tags()->attach(rand(1,2));
            $video->tags()->attach(rand(3,5));
        });

        User::factory(5)
            ->has(Passport::factory()) // __ONE_TO_ONE__
            ->has(Post::factory(5)->has(
                Image::factory())
                ->has(Comment::factory(5))) // _ONE_TO_MANY__
            ->has(Order::factory(5)->has(Invoice::factory()))// __HAS_ONE_THROUGH__
            ->has(Project::factory(2)->has(Task::factory(7))) // order of migrations matters, first projects then tasks
            ->has(Image::factory())
            ->create()
            ->each(function(User $user){
                $user->roles()->attach(rand(1,2));
                $user->roles()->attach(rand(3,5));
                $user->posts()->each(function(Post $post){
                    $post->tags()->attach(rand(1,2));
                    $post->tags()->attach(rand(3,5));
                });
            });


    }

    private function _formatters() {
        dump(fake()->name()); // firstName() lastName() , 'Dr. Zane stroman'  , string name(null | 'male' | 'female' $gender )
        dump(fake()->postcode()); // '12345' , string postcode(string $countryCode = null)
        dump(fake()->address()); // '1234 Main Street' , 
        dump(fake()->country()); // 'United States of America' )
        dump(fake()->phoneNumber()); // '(555) 555-5555' )
        dump(fake()->email()); // 'orval.trueutel@blick.com' 
        dump(fake()->password(2,6)); // min max 
        dump(fake()->creditCardType()); // 'Visa'
        dump(fake()->creditCardNumber()); // '4532 1488 0343

        dump(fake()->url());


    //    function imageUrl(
    //         int $width = 640,
    //         int $height = 480,
    // /       ?string $category = null, // used as text on the image
    // /       ?bool $randomize = true,
    // /       ?string $word = null,
    //         bool $gray = false,
    // /       ?string $format = 'png' ):string ;

        dump(fake()->imageUrl(640,480,'animals',true));

        dump(fake()->realTextBetween(10,20)); //text()
        dump(fake()->word()); // word()
        dump(fake()->sentence(6)); 

        dump(fake()->unique()->numberBetween(0, 100)); // unique number between 1 and 100
        dump(fake()->lexify('?????')); // random five letter string
        dump(fake()->numerify('#####')); // random five digit number
        dump(fake()->bothify('##??##')); // random string with two digits, two
        dump(fake()->randomElements(['a','b','c', 'd', 'd'],3)); // random three elements from the array
        dump(fake()->randomLetter()); // random letter
        dump(fake()->boolean());

        dump(fake()->randomFloat(2,20,30)); // random float with 2 decimal places between 20 and 30
        dump(fake()->numberBetween(20,30)); // random integer between 20 and 30

        dump(fake()->dateTime()); // random DateTime object - August 12, 1991
        dump(fake()->date('Y-m-d')); // random date in Y-m-d format - 1991-08-12
        dump(fake()->time('H:i:s')); // random time in H:i:s format - 14:30:00
        dump(fake()->dateTimeBetween('-1 week' , '+1 week')); // random DateTime object between 1 week ago and 1 week from now
        dump(now()->addYears(2)); // add 2 years to current date
        dump(now()->subYears(2)); //  substract 2 years from current date
        dump(now()->addMinutes(30)); // add 30 minutes to current date
        dump(now()->addHours(2)); // add 2 hours to current date
        dump(now()->addDays(10)); // add 10 days to current date
        dump(now()->addMonths(3)); // add 3 months to current date
    }
}
