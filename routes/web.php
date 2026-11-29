<?php

use App\Events\CommentAddedEvent;
use App\Events\ExampleEventEvent;
use App\Events\ForPusherEvent;
use App\Events\PostAddedEvent;
use App\Exceptions\CustomException;
use App\Http\Controllers\InvokableController;
use App\Http\Controllers\PhotoCommentController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViewController;
use App\Http\Requests\CustomRequest;
use App\Interfaces\ExampleInterface;
use App\Jobs\EmailCampaignJob;
use App\Jobs\ExampleJob;
use App\Jobs\GenerateInvoiceJob;
use App\Jobs\InventoryReservationJob;
use App\Jobs\NotifyAboutOrderStatusJob;
use App\Jobs\UpdateOrderStatusJob;
use App\Mail\TestMailClass;
use App\Models\Comment;
use App\Models\Image;
use App\Models\Order;
use App\Models\Passport;
use App\Models\Post;
use App\Models\Project;
use App\Models\Role;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use App\Models\Video;
use App\Notifications\BroadcastNotification;
use App\Notifications\ExampleNotification;
use App\Services\ExampleService1;
use App\Services\NotificationDispatcher;
use Illuminate\Bus\Batch;
use Illuminate\Console\View\Components\BulletList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Benchmark;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Lottery;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use PHPUnit\Metadata\Group;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});


Route::get('/implicit-binding/{user}',function(User $user){// implicit binding , http://127.0.0.1:8080/implicit-binding/1
    return $user->email;
});
Route::get('/controller-implicit-binding/{user:name}',[UserController::class,'show']);// http://127.0.0.1:8080/controller-implicit-binding/ahmed%20ayman
// __PROTECTING_ROUTES__
Route::middleware('auth')->group(function(){
    Route::get('/route-protected-by-middleware',  
    [UserController::class,'create']); //http://127.0.0.1:8080/route-protected-by-middleware
    Route::get('/another-route-protected-by-middleware',[UserController::class,'create']); //http://127.0.0.1:8080/another-route-protected-by-middleware
});

Route::get('/route-protected-rate-limeter',function(){
    return view('welcome');
})->middleware(['throttle:rate_limit']);// rate_limit defined in app/Provider/AppServiceProvider.php //http://127.0.0.1:8080/route-protected-rate-limeter

Route::get('/test-ip',function(Request $request){
    return $request->ip();

});//http://127.0.0.1:8080/test-ip

Route::get('/signed-route',function(){ //http://127.0.0.1:8080/signed-route
    // display form another route:
     // echo url()->temporarySignedRoute('signed-route',now()->addMinutes(30),['user'=> 1]);
     // for e.g. unsubscribe link, temporary link to register for free course ,  http://127.0.0.1:8080/signed-route?expires=1773716062&user=1&signature=8ec25b3b3c9b6225259880ba0b42e9f1c2eeb6636cb52b68c017ed1b77f04779
        return 'temporarySignedRoute';
})->name('signed-route')->middleware('signed');

Route::get('knowing-signed-route',function(){
    $url = url()->temporarySignedRoute('signed-route',now()->addMinutes(30),['user'=> 1]);
    return $url;
});//http://127.0.0.1:8080/knowing-signed-route

Route::get('/rate-limeter',function(){
       $executed =  RateLimiter::attempt(
            'send-message:',
            $perMinute = 5,
            function(){
                return 'message sent'; // result from the function that we want to protect
            });
            dump($executed);
            if(!$executed){
                return 'Too many messages sent!'; 
            }
}); //http://127.0.0.1:8080/rate-limeter

// __ENCRYPTION_HASHING__
Route::get('/encryption-hashing',function(){ //http://127.0.0.1:8080/encryption-hashing
    dump(Crypt::encryptString('string to encrypt'));
    dump(Crypt::decryptString('eyJpdiI6IkN3N3pjc0ZnMzRKRFgrVXJOQmp1YlE9PSIsInZhbHVlIjoiSGtVNCtaOTdtc1dlVUwxRUY1ais2N1lCNWxOU0daMEFBWVhMbndLOTAvcz0iLCJtYWMiOiI4MjliMzEwMGQ1OGE0ZGIwMTVmNmRhMjkzM2E3Mjk0Njc1OTczNGUxZDVjOTNjNTQ4ZTRjNjgyMDlkMmQ2ZWY5IiwidGFnIjoiIn0='));
    dump(Hash::make('password to be hashed'));
    dump(Hash::make('password to be hashed'));
    if(Hash::check('password to be hashed','$2y$12$B85l6GK44fLyYIraTm0tQ.Ixfr5Et0/IvOWQZT/P5dNMA3IOsDGmW')){
        dump('password correct');
    }
    if(Hash::check('password to be hashed','$2y$12$UIBYtXv2.yZYx/yHscGB7OvaAk6ipnhkMS1dq87znSnZnd9cUlmJ.')){
        dump('password correct');
    }

});

// __CONTROLLERS__
//if you want to suplement resource controller, put you route definition before Route::resource here
// Route::resource('photos',PhotoController::class);
Route::resource('photos', PhotoController::class)->only(['index','create','store','show','edit','update','destroy']); // http://127.0.0.1:8080/photos/
// Route::resource('photos',PhotoController::class)->only(['index','create']);;
// Route::resource('photos',PhotoController::class)->except([
//     'create'
// ]);
Route::apiResource('photos',PhotoController::class); // without create, edit routes

// single action controller 
Route::get('/invokable-controller',InvokableController::class); // http://127.0.0.1:8080/invokable-controller

// nested resources
Route::resource('photos.comments',PhotoCommentController::class); // produces url like this /photo/{photo}/comments/{comment}
// http://127.0.0.1:8080/photos/1/comments/2

// __VIEWS__
Route::get('view-basics/{name}/{id?}',[ViewController::class,'basics']); //http://127.0.0.1:8080/view-basics/ahmed/2


Route::get('/work-with-html',[ViewController::class,'workwithhtml']);//http://127.0.0.1:8080/work-with-html

// __VIEW_COMPOSERS__
Route::get('/viewcomposer',[ViewController::class,'viewcomposer']);// http://127.0.0.1:8080/viewcomposer
// view composers may be particularly useful if the same view is returned by multible routes or controllers and always needs a particular piece of common data


// __ANONYMOUS_COMPONENTS__
Route::get('/anonymous-components',[ViewController::class,'anonymouscomponents']); // http://127.0.0.1:8080/anonymous-components


Route::get('/class-components',[ViewController::class,'classcomponents']); 
// http://127.0.0.1:8080/class-components


Route::get('/component-layouts',[ViewController::class,'layouts']);
// http://127.0.0.1:8080/component-layouts

//__INERITANCE_LAYOUTS__
Route::get('/inheritance-layouts',[
ViewController::class,'inheritancelayouts']);
// http://127.0.0.1:8080/inheritance-layouts



Route::get('/service-providers',function(ExampleService1 $service)// http://127.0.0.1:8080/service-providers
{
        $r = app(ExampleService1::class); 
        dump($r->service1Method());
        return $service->service1Method();
});


Route::get('/binding-interface',function(ExampleInterface $service)// http://127.0.0.1:8080/binding-interface
{
    return $service->methodThatShouldBeImplemented();
});

Route::get('/binding-interfaces-at-runtime', [PhotoController::class,'index']); // http://localhost:8080/binding-interfaces-at-runtime

Route::get('/tagged-binding',function(NotificationDispatcher $service){
        return $service->sendNotification('concrete message');
}); // http://127.0.0.1:8080/tagged-binding


Route::get('/facades',function(Illuminate\Contracts\Routing\ResponseFactory $response){
    // return Response::json([
    //     'name'=>'ahmed'
    // ]);
    //  -----------------------------
    // return Response()->json([
    //     'name'=>'ahmed'
    // ]);
    //  -----------------------------
    //  dd(app('hash')); // http://laravel.com/docs/11.x/facades#facade-class-reference
    //  -----------------------------
    
    // https://laravel.com/docs/11.x/contracts#contracts-reference
        return $response->json([
            'name'=>'ahmed'
        ]);

}); // http://127.0.0.1:8080/facades

// http://laravel.com/api/11.x/Illuminate/Support/Facades.html



// __MIDDLEWARE__

Route::get('/middleware',function(){ // http://127.0.0.1:8080/middleware?token=my-secret-token

    return 'verified by middleware successfully';   
})->middleware(/*ExampleMiddleware::class*/ 'example.middleware:parameter');


Route::get('/middleware-in-controller',[PhotoController::class,'index']);//http://127.0.0.1:8080/middleware-in-controller?token=my-secret-token

//? __REQUEST____REQUEST____REQUEST____REQUEST____REQUEST____REQUEST____REQUEST__


Route::match(['get','post'],'/testing/request',function(Request $request)// http://127.0.0.1:8080/testing/request
{

        /* ================================================================
         |-----------------------------------------
         !|   basics
         |-----------------------------------------
         */
        if($request->isMethod('get')){
            return ('this is get request');
        }
        // ----------------------------
        // dump($request->path());
        // ----------------------------
        // if($request->is('testing/*')){ //for path
        //     dump('checking request path');
        // }
        // ----------------------------
        // if($request->routeIs('route.*')){ // for route name
        //     dump('checking route name');
        // }
        // ----------------------------
        // dump($urlWithoutQueryString = $request->url());
        // ----------------------------
        // dump($fullUrl = $request->fullUrl());
        // ----------------------------
        //dump($request->query('query','default'));
        // ----------------------------
        //============================================================================
        // if($request->accepts(['text/html'])){ //'application/json'
        //     dump('web browser sent matching Accept header or no any Accept header');
        // }
        // else{
        //     dump('web browser sent non matching Accept header');
        // }
        
        // if($request->expectsJson()){ // if there is no Accept: application/json in request then returns false
        //     dump('thereis Accept: application/json in request');
        //     dump('we shoul send json as a response');
        // } 
        // else{
        //     dump('there is no Accept: application/json in request');
        // }
        //====================================================================
        // |-----------------------------------------
        //! |   token,headers
        // |-----------------------------------------
        // dump($request->bearerToken());
        // dump($request->header('X-header-Name'));
        //======================================================================
        //!|-----------------------------------------
        //!     sending form, json 
        //!|-----------------------------------------
        // dump($request->input('name')); //input name from html form
        // dump($request->input('user.name')); // if array or json
        // dump($request->boolean('archived')); // convert input chechbox name=archived to boolean, for 1, "1", true,"true", "on",  and "yes" .
        // if($request->has('name')){
        //     dump('request has name input');
        // }     
        // dump($request->except('archived')); // without archived input
            
        // |-----------------------------------------
        //!     files 
        // |-----------------------------------------
        // dump($request->file('photo')->getClientOriginalName()); // getClientOriginalExtension, getClientMimeType, guessClienExtension

        // $path= $request->photo->store('images'); // images just a folder, stores at storage/app/images on local, can be other discs ->store('images','s3')
        // dump($path);
        return redirect()->route('route.test.flash')->withInput(); // flashed for next request



})->name('route.name')->withoutMiddleware(Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class); 


Route::get('/testing/request/flash',function(Request $request)
// http://127.0.0.1:8080/testing/request/flash
{
    $username = $request->old('name');
    dump($username);

})->name('route.test.flash');                   
                    


//? __RESPONSE____RESPONSE____RESPONSE____RESPONSE____RESPONSE____RESPONSE__

Route::get('/response/{user?}', function(Request $request,User $user)// http://127.0.0.1:8080/response/1
{

    //!-----------------------------------------
    //!     sending form, json 
    //!-----------------------------------------
   

    // return ['name'=>'Adam']; // by default this is json response
    // return $user;
    // return response()->json([
    //     'name' => 'Will',
    //     'state' => 'CA'
    // ]);

    //!-----------------------------------------
    //!     cookie, headers
    //!-----------------------------------------
    
    // return response('Hello World')->cookie( // creates cookie
    //     'name',
    //     'value',
    //     // $minutes,
    //     // $path,
    //     // $domain,
    //     // $secure,
    //     // $httpOnly
    // );
    // return response('Hello World',)->withoutCookie('name'); // deletes cookie by name

    // return response('Hello World',200)
    //         ->header('Content-Type','text/plain') 
    //         ->header('X-Header-One','Header Value');

    //!-----------------------------------------
    //!     redirection
    //!-----------------------------------------
    
    // return redirect()->away('https://www.google.com');
    // return redirect('dashboard');
    // return redirect()->route('route.test.flash',['id'=>1]); // named route
    // return redirect()->action(
    //     [PhotoController::class,'show'],
    //     ['photo'=>3]
    // );
    // return redirect('dashboard')->with('status','Profile updated!'); // then we can get the value $request->session()->get('status')
    // return back();
    // return back()->withInput(); // for showing validation errors, flash
    // return redirect('form')->withInput( // flash message
    //     $request->except('password') // all inputs without password input
    // );
    //!-----------------------------------------
    //!    files http://127.0.0.1:8080/response/1
    //!-----------------------------------------

    // return response()->download(storage_path('app\private\images\1YbB0rLGrw7a2kG25X0YQdMVul9NhVX42p90FiDN.jpg'));
    return response()->file(storage_path('app\private\images\1YbB0rLGrw7a2kG25X0YQdMVul9NhVX42p90FiDN.jpg'));
});


//?__SESSION____SESSION____SESSION____SESSION____SESSION____SESSION____SESSION__

Route::get('/test-session',function(Request $request){ //  http://127.0.0.1:8080/test-session
       
  

// echo $request->session()->get('key','default');
 
// echo $request->session()->get('key','default');

// dump($request->session()->get('key','default')) ;
//  echo "<div style='color:red'>test</div>";
// ob_start(); // نفس اللي dump بتعمله 
//  echo str_repeat("x", 100000); // output ضخم جداً

// dump($request->session()->get('key','default')) ;
// $request->session()->forget('key'); // forget session value
//  $request->session()->put('key',123);
// $value = $request->session()->pull('key','default'); // pull session value and delete it 
        // echo $value; 
        // $request->session()->flush(); // clear entire session 

        // $request->session()->flash('status','Task Was Successful!'); // session exists only for next request 

        // dump($request->session()->get('status','default'));

        // check if session exists
       // if($request->session()->has('key')) dump('session has key and value is not null');
       echo($request->session()->get('key','default'));
 $request->session()->put('key',123);
    // return response('ok'); // ضيف return
});

Route::get('/test-session2', function (Request $request) {// http://127.0.0.1:8080/test-session2

    // قراءة القيمة قبل أي تعديل
    $before = $request->session()->get('key', 'default');

    // كتابة قيمة
    $request->session()->put('key', 123);

    // قراءة بعد الكتابة داخل نفس request
    $after = $request->session()->get('key', 'default');

    return [
        'before' => $before,
        'after' => $after,
        'session_all' => $request->session()->all(),
    ];
});


//? __CONFIGURATION____CONFIGURATION____CONFIGURATION____CONFIGURATION__

Route::get('/configuration',function(){ // http://127.0.0.1:8080/configuration

        dump(App::environment());

        config(['app.timezone' => 'UTC']); // set at runtime
        dump(config('app.timezone','default value'));

        config(['app.locale'=>'pl']);
        dump(config('app.locale'));

        dump(env('APP_ENV','default value')); // second argument default if APP_ENV not available in .env, env function should be used mostly in config folder

        if(App::environment(['local','staging'])){
            return "The envirnment is either local OR staging...";
            // use different cache driver for local for example
        }
        // in TERMINAL => use $ php artisan about (command) 
});


//? __COLLECTIONS____COLLECTIONS____COLLECTIONS____COLLECTIONS____COLLECTIONS__

Route::get('/collections',function(){ // http://127.0.0.1:8080/collections

        dump(collect([1,2,3,4])->min());
        dump(collect([1,2,3,4])->max());
        dump(collect([1,2,3,4])->sum());
        dump(collect([1,2,3,4])->count());
        dump(collect([1,2,3,4])->avg());

        collect([1,2,3,4])->dump(); 
        echo 1; // executed

        // collect([1,2,3,4])->dd();
        // echo 1; // not executed

        $collection = collect([0,1,2,3,4]);
        $filtered = $collection->filter(function(int $value, int $key){
            return $value > 2; // filter without callback removes false values from array
        });
        dump($filtered->all());
        dump($filtered);

        $collection = collect([1,2,3,4]);
        $filtered = $collection->reject(function(int $value, int $key){
           return $value > 2; 
        });
        dump($filtered,$filtered[1]);

        $collection = collect([1,2,3,4]);
        $multiplied = $collection->map(function(int $item, int $key){
            return $item * 2 ; // new collection
        });
        dump($multiplied);

        $collection->transform(function(int $item, int $key){
            return $item *3 ; // changes existing collection
        });
        dump($collection);

        $collection = collect([1,2,3,4]);
        $collection->each(function(int $item, int $key){
            echo $item +1;
            // do smth with each item, does not return or create new collection
        });
        dump($collection);

        $collection = collect(['john','william', null])->map(function($name){
            return strtoupper($name);
        })->reject(function(string $name){
            return empty($name);
        });
        dump($collection);

        $collection = collect([
            ['name' => 'Desk', 'price' => 200],
            ['name' => 'Chair', 'price' => 100],
            ['name' => 'Bookcase', 'price' => 150],

        ]);
        // use a callback to avoid treating 'price' as a function name
        $sorted = $collection->sortBy(function($item){
            return $item['price'];
        }); // also can sortByDesc
        dump($sorted);

        $array =[
            ['name' => "adam", 'age' => 30],
            ['name' => "john", 'age' => 29],
            ['name' => "william", 'age' => 28],
            ['name' => "samantha", 'age' => 27],
        ];
        $users = collect($array);
        return view('testViews.collections.chunk',['users'=>$users]);
});


//? __HELPERS____HELPERS____HELPERS____HELPERS____HELPERS____HELPERS____HELPERS__
Route::get('/helpers',function(){ // http://127.0.0.1:8080/helpers

    // abort(403);

    //!-----------------------------------------
    //!    paths
    //!-----------------------------------------
    
    dump(public_path()); // public directory, alse argument possible public_path('css/app.css');

    dump(app_path()); // app directory
    
    dump(base_path()); // root

    dump(config_path()); // config directory

    dump(storage_path('app/file.txt'));

    //!-----------------------------------------
    //!    links
    //!-----------------------------------------

    dump(action([
        ViewController::class,'basics'],
        ['name'=>'ahmed','id' => 1])
        );

    dump(asset('img/photo.jpg')); // used in view files

    dump(route('route.name',['id'=>1])); // absolute path
    dump(route('route.name',['id'=>1],false)); // relative path , /user/1

    dump(url('user/profile',[1,2,3])); // http://127.0.0.1:8080/user/profile/1/2/3 
    dump(url()->current());
    dump(url()->full); // including the query string...

    //!-----------------------------------------
    //!    String
    //!-----------------------------------------

    dump(Str::limit("The quick brown fox jumps over the lazy dog",20)); // truncates string ended with default value => '...'
    dump(Str::limit("The quick brown fox jumps over the lazy dog",20,'(...)')); //end with set value '(...)'
    dump(Str::limit("The quick brown fox jumps over the lazy dog",20,'')); //end with set value '' 

    dump(Str::mask('john@dow.com','*',3)); // mask after 3 chars
    dump(Str::mask('john@dow.com','*',-3)); // mask last 3 chars
    dump(Str::mask('john@dow.com','*',2,3)); // mask 3 chars after 2 chars

    $string ='7769814447686829';
    $string_length = Str::length($string);
    dump(Str::mask($string,'*',-($string_length-3),($string_length-6)));

    dump(Str::password(12));
    dump(Str::plural('woman'));
    dump(Str::singular('cars'));
    dump(Str::singular(Str::plural('woman')));
    dump(Str::slug('laravel 11 Framework','-'));
    dump(Str::reverse('Hello World'));
   

    //!-----------------------------------------
    //!    Miscelanous
    //!-----------------------------------------

    dump(app()); // get entire container
    dump(app('App\Services\ExampleService1')->service1Method()); // get sevice from container (#binding property)

    // dump(auth()->user());
    dump(config('app.timezone'));
    dump(env('APP_ENV','production'));
    dump(fake()->firstName()); // for prototyping, name, address, text, email 
    dump(fake('nl_NL')->name());
    dump(__('Welcome to our application'));
    $array = [
        'name' => 'John',
        'order' => [
            'column' => 'created_at',
            'direction' => 'desc'
        ]
    ];

    dump(Arr::query($array));
   
    dump(now()->addMinutes(3));

//? __FOR_HTML_FORM____FOR_HTML_FORM____FOR_HTML_FORM____FOR_HTML_FORM__

    dump(csrf_field()); // for blade {{ scrf_field}}

    dump(method_field('DELETE')); // PUT , PATCH 

    // Benchmark::dd([ // how much time particular scenario takes
    //         'Scenario 1'=> fn() =>sleep(1),
    //         'Scenario 2'=> fn() =>sleep(1),
    //         'Scenario 3'=> fn() =>User::count()

    // ], iterations: 3); // repeat for average value

    dump(Lottery::odds(1,3)->choose());
    echo Lottery::odds(1,10)->winner(fn()=> 'You won!')->loser(fn()=> 'You lose!')->choose();

    function random(): int{
        return once(function(){
            return random_int(1,1000);
        });
    }
    echo random();
    echo random();

    dd('code after this is not executed');
    dump('not executed');




});


//? __LOCALIZATION____LOCALIZATION____LOCALIZATION____LOCALIZATION__

Route::get('/localization/{locale?}',[ViewController::class, 'localization']); // http://127.0.0.1:8080//localization


//? __LOCALIZATION_EXAMPLE_APP__
Route::prefix('{locale?}')->group(function(){

    Route::get('address-1',function(){ // http://127.0.0.1:8080/en/address-1
        return __('Welcome :name',['name'=> "Robert"]) . route('localized-route-2');
    })->name('localized-route-1');


    Route::get('address-2',function(){ // http://127.0.0.1:8080/en/address-2
        return __('Welcome :name',['name'=>"Adam"]) . route('localized-route-1');
    })->name('localized-route-2');
});


Route::get('/choose-language/{locale}',function(Request $request,$locale){ // http://127.0.0.1:8080/choose-language/pl
        $request->session()->put('app_locale',$locale);
        return back();
});

Route::get('/validation',function(){  // http://127.0.0.1:8080/validation
        return view('testviews.validation.form');
});

Route::post('/validation',function(Request $request){
        // dd($request->input());

        // validate() automatically redirects back, sessions flash, $errors variable presents in view
        $request->validate([
            // 'email' => 'email|unique:users'
            // 'email'=> 'email|unique:users,email_address', // change column to query by  (default `email`)
            // 'title' => 'bail|required|string|max:10', // bail = if fails, do not check rest, if string fails, max will not be checked,
            // 'photo' => 'mimetypes:image/jpeg,image/jpg,image/png,image/gif', // but user can image.txt, therefore:
            // 'photo'=>['required','extensions:jpg,png'],
            // 'photo' => 'required|image|max:1024',
            // 'name' =>[
            //     'required' ,
            //     function(string $attribute, mixed $value, Closure $fail){ // custom validation rule
            //         if($value === 'John'){
            //             // $fail("You cannot pass {$value} as {$attribute}. ");
            //             $fail('validation.custom_rule')->translate([
            //                 'value' => $value,
            //                 // 'attribute' => $attribute
            //             ],'pl');
            //         }
            //     },
            // ],
            // 'name' => ['required','string',new Uppercase], // Uppercase custom validation rule
            // 'author.description' => 'required', // for nested field data form HTPP request, Postman/Insomnia: JSON Body, Accept application/json, Content-Type application/json

            'credit_card_number' => 'required_if:payment_type,cc', 
            'publish_at' => 'nullable|date', // nullable for optional field (nothing or date)
            'start_date' => 'required|date|after:tomorrow',
            'v1\.0' => 'required', // escape dot because . means array (for field named v1.0), not working becouse php replaces dot with _ 
            'password' => 'current_password' // current_password:api api - guard
            // Validate that a string is exactly 12 charasters long...
            // 'title' => 'size:12';
            // Validate that a provided integer equals 10...
            // 'seats' => 'integer|size:10';
            // Validate that an array has exactly 5 elements...
            // 'tags' => 'array|size:5';
            // Validate that an uploaded file is exactly 512 kilobytes...
            // 'image' => 'file|size:512';

        ]);

        return '<h1>form sent!</h1>';
})//->withoutMiddleware([Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
;


Route::post('/validation-custom-class/{optionalParameter?}', 
    function(CustomRequest $request){ // will automatically perform validation based on CustomRequest class
        // Retrieve the validated input data...
        dump($request->validated());

        return '<h1>form sent! </h1>';

});

Route::get('/validation-multiple-forms', function(){ //http://127.0.0.1:8080/validation-multiple-forms

    return view('testviews.validation.multiple-forms');
});


Route::post('/validation-multiple-forms', function(Request $request){ 

    if($request->has('formNameFirst')){
        // dump('first form sent');
        $firstFormValidator = Validator::make($request->all(),[
            'email' => 'email|unique:users',
        ]);
        if($firstFormValidator->fails()){
            return redirect()->back()->withErrors($firstFormValidator,'formNameFirst')->withInput();
        }
        // Retrive the validated input...
        dump($firstFormValidator->validated());
    }elseif($request->has('formNameSecond')){
        // dump('second form sent');
        $secondFormValidator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
        if($secondFormValidator->fails()){
            return redirect()->back()->withErrors($secondFormValidator,'formNameSecond')->withInput();
        }
        dump($secondFormValidator->validated());

        sleep(3);

        // saving operation in database, e.g. store blog post data
        // .....
        return redirect('/list-of-posts');
    }
});

Route::get('/logging',function(){ // http://127.0.0.1:8080/logging

    // Log::info('This is a custom info log message. '); // log to the default channel

   // Log::channel('mycustomlog')->emergency('This is a custom emergency log message.');
    // Log::channel('mycustomlog')->alert('This is a custom alert log message.');
    // Log::channel('mycustomlog')->critical('This is a custom critical log message. ');
  //  Log::channel('mycustomlog')->error('This is a custom error log message');
    // Log::channel('mycustomlog')->warning('This is a custom warning log message');
    // Log::channel('mycustomlog')->notice('This is a custom notice log message');
    // Log::channel('mycustomlog')->info('This is a custom info log message.');
    // Log::channel('mycustomlog')->debug('This is a custom debug log message.');
    //? In descending order of severity, these log levels are: emergency, alert, critical, error, waring, notice, info, and debug

    Log::stack(['single','mycustomlog'])->info('logged to a couple of channels'); // The stack channel is used to aggreate multiple log channels into a single channel
});


//? __ERRORS__ 
Route::get('/errors-laravel-built-in-exception',function(){ // http://127.0.0.1:8080/errors-laravel-built-in-exception

        // e.g. ModelNotFoundException, NotFoundHttpException,MethodNotAllowedHttpExcetion, TokenMismatchException

        return view('testviews.errors.errors-search-form');
});

Route::post('/errors-laravel-built-in-exception-send-form',function(Request $request){
    // try{
    //     $user = User::findOrFail($request->input('user_id')); // if fails it throws exception so that we do not need to do ourselfs(outside catch block, we don't have to catch it)
    // } catch (Throwable $exception){
    //     return back()->withError($exception->getMessage())->withInput();
    // }

    // OR in seprate file like user repository:
    $userRepository = new class {
        public function getUser($id){
            $user = User::find($id);
            if(!$user){
                throw new ModelNotFoundException("User with id {$id} not found");

            }
            return $user;
        }

    };

    try{
        $user = $userRepository->getUser($request->input('user_id')); 
    } catch(throwable $exception){
        return back()->withError($exception->getMessage())->withInput();

    };





    return view('testviews.errors.errors-index',compact(['user']));// compact(['user'] === ['user' => $user]
});


Route::get('/errors-custom-exception',function(){ // http://127.0.0.1:8080/errors-custom-exception
        try {
            return view('welcome',[
                // 'data' => $missingVariable
                ]); 
        } catch(Throwable $exception){
            report($exception); // log the exception to the default log handler,
           throw new CustomException($exception->getMessage());

        };
});

//? __CACHE__ 

Route::get('/cache', function(){ // http://127.0.0.1:8080/cache

    //!-----------------------------------------
    //!   put data to cache
    //!-----------------------------------------

    // Cache::put('cacheFor10Seconds', 'This is value for cacheFor10Seconds key',$seconds = 10); // cache for 10 seconds

    // Cache::put('cacheFor10Minutes', 'this is value for cacheFor10Minutes key',now()->addMinutes(10)); // cache for 10 minutes

    // Cache::store('array')->put('cacheChooseDriver', 'value for cacheChooseDriver key', 600); // cache for 600 seconds, using array driver

//=================================================================================
    // $value = Cache::remember('cacheRemember', $seconds = 10, function () { // if key does not exist or is expired then put data to cache 
    //     echo 'not from cache';
    //     return 'result of some operation, e.g. database query';
        
    // });
    // dump($value);
//=================================================================================

    //!-----------------------------------------
    //!   get cache data
    //!-----------------------------------------

    // dump(Cache::get('cacheFor10Seconds','default'));
    // dump(cache('cacheFor10Seconds','default'));
    // dump(Cache::get('cacheFor10Minutes'));
    // dump(Cache::store('array')->get('cacheChooseDriver'));
//=================================================================================
    // Cache::put('getFromCacheOrExecuteCallback', 'value for getFromCacheOrExecuteCallback key', 10); // cache for 10 seconds
    // $value = Cache::get('getFromCacheOrExecuteCallback',function(){ // if key exists in cache then return its value, otherwise execute callback, but not store in cache
    //     echo 'not from cache';
    //     return 'result of some operation, e.g. database query';
    // });
    // dump($value);
//=================================================================================

    //!-----------------------------------------
    //!   delete cache 
    //!-----------------------------------------
    // Cache::forget('cacheFor10Minutes'); // delete cache key
    // Cache::flush(); // delete all cache keys
    // if(Cache::has('cacheFor10Seconds')){
    //     dump('cacheFor10Seconds key exists');}
});
//? __HTTP_CACHE__

Route::middleware('cache.headers:public;max_age=2628000;etag')->group(function(){ // http://127.0.0.1:8080/http-cache
    Route::get('/http-cache',function(){
        return response('This is a response with HTTP cachee '); // if response is changed then the etag hash will be changed, as a result web browser will load new content form server 
    });
});

//? __FILESYSTEM__

Route::get('/filesystem',function(){ // http://127.0.0.1:8080/filesystem

    //!-----------------------------------------
    //!   put content 
    //!-----------------------------------------

    // Storage::put('example.txt', 'Content'); // store to the default disk: storage/app/example.txt

    // Storage::disk('s3')->put('example.txt','Contents'); // store to the s3 disk: storage/app/example.txt

    // Storage::disk('public')->put('folder1/example2.txt','Contents'); // store to the public disk: storage/app/public/example.txt
    // Storage::disk('public')->prepend('folder1/example2.txt','Prepended Contents'); // prepend to the file
    // Storage::disk('public')->append('folder1/example2.txt','Appended Contents');

    //!-----------------------------------------
    //!   get content 
    //!-----------------------------------------

    // return Storage::disk('public')->download('folder1/example2.txt'); // get content of the file // if there is dump() before this line, then it does not work 
    // $contents = Storage::disk('public')->get('folder1/example2.txt');
    // dump($contents);

    // $res = Storage::disk('public')->copy('folder1/example2.txt','folder2/example2_copy.txt'); // copy file
   // $res = Storage::disk('public')->move('folder1/example2.txt','folder2/example2_moved.txt'); // move file
   // $res = Storage::disk('public')->delete('folder2/example2_moved.txt'); // delete file
    // dump($res);

    //!-----------------------------------------
    //!   file properties
    //!-----------------------------------------

    // dump(Storage::disk('public')->mimeType('folder1/example.txt')); // get mime type of the file
    // dump(Storage::disk('public')->size('folder1/example.txt')); // get size of the file
    // dump(Storage::size('images/1YbB0rLGrw7a2kG25X0YQdMVul9NhVX42p90FiDN.jpg')); // get size of the file 
    dump(Storage::path('file.jpg')); // get absolute path of the file
    dump(asset('storage/folder1/example.txt')); // get url of the file in public disk
});


//? __PROCESSES____PROCESSES____PROCESSES____PROCESSES__

Route::get('/processes-asynchronous', function() { // http://127.0.0.1:8080/processes-asynchronous

    $process = Process::start('dir'); // __ASYNCHRONOUS__ 
    while ($process->running()){
        echo 'we can do something here while process is running, for example run another process';
    }

    $result = $process->wait(); // wait for the process to finish
    return $result->output(); // get the output of the process
    
    });

Route::get('/processes-synchronous', function() { // http://127.0.0.1:8080/processes-synchronous

    $result = Process::run('dir'); // __SYNCHRONOUS__ 
    return $result->output(); // get the output of the process
    
    });

//? __EMAIL____EMAIL____EMAIL____EMAIL____EMAIL____EMAIL____EMAIL__

Route::get('/email', function(Request $request) { // http://127.0.0.1:8080/email 

    $orderService = new class {
        public $orderName = 'tablet';
        public $orderPrice = 10;

    };

    Mail::mailer('log') // without mailer() it will send to the default mailer specified in .env
        ->to($request->user())
        ->cc(['anotherUser@example.com','yestAnotherUser@example.com']) // `carbon copy` , anotherUser@example.com sees cc, for team members
        ->bcc('oneMoreUser@example.com') // `blind carbon copy` ,oneMoreUser@example.com does not see the other bcc, for newsletter 
        ->locale('en') 
        ->send(new TestMailClass($orderService));
        // ->queue(new TestMailClass()); // better to use queue() for sending email, because it will be sent in the background, and user will not wait for the email to be sent, but if you want to send email immediately, use send() method

    return 'Email sent successfully';
    // return new TestMailclass(); // preview in web browser
});


//? __EVENTS____EVENTS____EVENTS____EVENTS____EVENTS____EVENTS____EVENTS____EVENTS__
Route::get('/events', function(){ // http://127.0.0.1:8080/events

    $order = new class {
        public $product = 'Tablet';
        public $price = 35;

    };

    // DB::beginTransaction();
    // database query here 
    ExampleEventEvent::dispatch($order);
    // DB::rollBack();
    return 'event dispatched';

});

//? __SUBSCRIBERS__
Route::get('/subscribers', function(){ // http://127.0.0.1:8080/subscribers

    $post = new class {
        public $title = 'post title';
        public $content = 'post content';
    };
    $comment = new class {
        public $content = 'comment content';
    };

    PostAddedEvent::dispatch($post);
    CommentAddedEvent::dispatch($comment);

    return '<br> events dispatched';
});

//? __NOTIFICATIONS____NOTIFICATIONS____NOTIFICATIONS____NOTIFICATIONS____NOTIFICATIONS__
Route::get('/notifications',function(Request $request){ // http://127.0.0.1:8080/notifications

    // $invoice = new class {
    //     public $status = 'paid';
    // };
    $invoice = ['status' => 'paid'];


    Notification::send([$request->user()], new ExampleNotification($invoice));

});



//? __DATABASE_NOTIFICATIONS____DATABASE_NOTIFICATIONS____DATABASE_NOTIFICATIONS__
Route::get('/read-database-notifications', function(Request $request){ // http://127.0.0.1:8080/read-database-notifications

    foreach($request->user()->notifications as $notification){
        // $notification->markAsRead();
        dump($notification->type, $notification->data['status']);
    }

    foreach($request->user()->unreadNotifications as $notification){
        dump($notification->type);
    }
});


//? __BROADCASTING____BROADCASTING____BROADCASTING____BROADCASTING____
Route::get('/broadcasting', function(Request $request){ // http://127.0.0.1:8080/broadcasting

    // e.g. this route creates a new order, then we dispatch an event that new order has been placed. On the client side we listening for particular channel - after a client creates an order he listens in real time for status on his order. 

    $order = (object) ['id' => 1, 'price' => 123];
    ForPusherEvent::dispatch($order); // you only neet to fire the event as you normally would. By default, Laravel will broadcast the event using the event's class name 

    // or:
    // broadcast(new ForPusherEvent($order))->toOthers(); // broadcast to all except the current user
});
Route::get('/broadcasting-client-code', function(){ // http://127.0.0.1:8080/broadcasting-client-code
    return view('testviews.broadcasting.client');
    
});

Route::get('/client-events-first-client', function(){ // http://127.0.0.1:8080/client-events-first-client

    return view('testviews.broadcasting.client-events-first-client');

});
Route::get('/client-events-second-client', function(){ // http://127.0.0.1:8080/client-events-second-client

    return view('testviews.broadcasting.client-events-second-client');

});

Route::get('/broadcast-notification', function(Request $request){ // http://127.0.0.1:8080/broadcast-notification

    $invoice = (object) ['status' => 'paid'];
    Notification::send([$request->user()], new BroadcastNotification($invoice));
   
});
Route::get('/broadcast-notification-client-code', function(){ // http://127.0.0.1:8080/broadcast-notification-client-code

    return view('testviews.broadcasting.broadcast-notification-client-code');

});


//? __QUEUES____QUEUES____QUEUES____QUEUES____QUEUES____
Route::get('/queues', function(){ // http://127.0.0.1:8080/queues
    
    // dispatch(function(){
    //     sleep(5);
    //     Storage::disk('public')->put('folder1/example.txt', 'This is a new line added to the file at ' . now());
    // });
    
    $somethingToWorkWith = (object) ['uploaded'=> 'path'];
    // ExampleJob::dispatch($somethingToWorkWith)->afterCommit(); // afterCommit() ensures that the job is only dispatched if the database transaction is successful. If the transaction fails, the job will not be dispatched.
   ExampleJob::dispatch($somethingToWorkWith)->delay(now()->addMinutes(10));
});

//? __CHAINING_QUEUES_JOBS____CHAINING_QUEUES_JOBS____CHAINING_QUEUES_JOBS__
Route::get('/chaining-queues-jobs', function(){ // http://127.0.0.1:8080/chaining-queues-jobs 

    // customer makes an order ...
    $order = (object) ['item' => 'nintendo 1500'];

    Bus::chain([
        new InventoryReservationJob($order),
        new GenerateInvoiceJob($order),
        new NotifyAboutOrderStatusJob($order),
        new UpdateOrderStatusJob($order),
    ])->onConnection('database')->onQueue('default')->dispatch(); // onQueue('default') queue name
    // onConnection('database')->onQueue('default')  optional
    // php artisan queue:work --queue=default 
});

//? __JOB_BATCHING____JOB_BATCHING____JOB_BATCHING____JOB_BATCHING__
Route::get('/job-batching', function(){ // http://127.0.0.1:8080/job-batching 

   $batch = Bus::batch([
        [
            new EmailCampaignJob(1,100),
            new EmailCampaignJob(101,200)
        ], // Parallel, does not wait for finish, proceeds further:
        new EmailCampaignJob(201,300),
        new EmailCampaignJob(301,400),
        new EmailCampaignJob(401,500),
    ])->before(function(Batch $batch){
        // The batch has been created but no jobs have been added... , we can do something in the backend
    })->progress(function(Batch $batch){
        // A single job has completed successfully...
        echo $batch->progress(); // The completion percentage of the batch(0-100)
    })->then(function(Batch $batch){
        echo 'All jobs completed successfully';
    })->catch(function(Batch $batch, Throwable $e){
        echo $e->getMessage();
        // First batch job failure detacted... , the rest are not executed
    })->finally(function(Batch $batch){
        echo 'executed regeardless of whether an exception is thrown or not';
        // The batch has finished executing... 
    })->onConnection('database')->onQueue('default')->dispatch();

    return $batch->id;
});

Route::get('/batch/{batchId}', function(string $batchId){ // http://127.0.0.1:8080/batch/a269dfa2-8ec4-4da0-bb1e-03044a79f736

        return Bus::findBatch($batchId); // thanks to this we can update UI


});


//? __DATABASE____DATABASE____DATABASE____DATABASE____DATABASE__
Route::get('/database', function(){ //http://127.0.0.1:8080/database

   
     //!------------------------------
     //!  select 
     //!------------------------------
 
    //  dump(DB::select('select * from users where id = ?',[1]));
     dump(DB::select('select * from users where id = ? and sleep(1)',[1]));
    //  dump(DB::select('select * from users where id = :id',['id'=>1])); //named binding
    //  dump(DB::select('select count(id) as users_number from users'));
    //  dump(DB::scalar('select count(1) from users')); // single value

     //? choose connection
    //  dump(DB::connection('sqlite')->select('select * from users'));
    //  dump(DB::select('select * from users')); // default connection


     //!------------------------------
     //!  insert
     //!------------------------------
    
    //  dump(DB::insert('insert into users(name, email, password) values (?, ?, ?);',['john','Marc3@email.com','password']));



     //!------------------------------
     //!  update
     //!------------------------------

    // dump(DB::update(
    //     'update users set name = "updated" where id = ?', [2]
    // ));



     //!------------------------------
     //!  delete
     //!------------------------------

    // dump(DB::delete('delete from users where id = ?',[4]));

    // dump(DB::statement('truncate table users'));
    // dump(DB::statement('drop table users')); // detele table

    //? transactions
    // DB::transaction(function(){
    //     DB::update('update users set name = "new name" where id = 1');
    //     // ...
    //     // throw new Exception;
    //     DB::update('update users set name = "new name2" where id = 2');

    // }, 5 // 5 attempts
    // );

    // dump(DB::pretend(function(){
    //     User::where('name2','Tre Walker')
    //     ->orderBy('id')
    //     ->take(10)
    //     ->get();
    // }));

});

Route::get('/eloquent-models', function(Request $request){  // http://127.0.0.1:8080/eloquent-models

    //? create
    // $post = new Post();
    // $post->title = 'post title'; // can be from $request->name
    // $post->content = 'post content';
    // $post->user_id = 1;
    // dump($post->save()); // returns true if successful, false otherwise
    // Post::create([
    //     'title' => 'post title',
    //     'content' => 'post content',
    //     'user_id' => 1
    // ]);

    // //? find , update
    // $post = Post::find(2);
    // $post->title = 'updated title';
    // dump($post->save());

    // $post = Post::withoutEvents(function() {
    //     $post = Post::find(3);
    //     $post->title = 'updated title without events';
    //     return $post->save();
    // });

    // dump($post);




    // //? get all
    // dump(Post::get());
    // dump(Post::withTrashed()->get()); // get all including soft deleted records

    // //? delete
    // $post = Post::find(2);
    // dump($post->delete());
    // Post::truncate(); // delete all records from the table, but not the table itself
    // Post::destroy([3,4,5,6]); // delete multiple records by id

    // dump(Post::olderThanYear()->orderBy('created_at')->get()); 
});


Route::get('/one-to-one',function(){ // http://127.0.0.1:8080/one-to-one

    dump(User::find(1)->passport->issuing_country);
    dump(Passport::find(1)->user->name);
});

Route::get('/one-to-many',function(Request $request){ // http://127.0.0.1:8080/one-to-many

    // dump(User::find(1)->posts()->get());

    // dump(User::find(1)->posts()->where('title',"Mock Turtle: 'why.")->first()); // can use get(); instead first to get all without limit 1
    
    // dump($request->user()->posts()->get());

    // dump(Post::find(6)->user->name);
    dump(Post::whereBelongsTo(User::where('id','>',3)->get())->get());
    
});


Route::get('/has-one-of-many',function(Request $request){ // http://127.0.0.1:8080/has-one-of-many

    dump(User::find(1)->latestPost->title);
    dump($request->user()->latestPost->likes);
    dump(User::find(1)->posts()->orderBy('id','desc')->first()->likes);
    dump(User::find(1)->posts()->orderBy('updated_at','desc')->first()->title);
    dump(User::find(1)->latestPostUpdated->title);

});

Route::get('/has-one-through',function(){ //http://127.0.0.1:8080/has-one-through
        dump(User::find(1)->invoice()->first()->total_items);
});


Route::get('/has-many-through',function(){ //http://127.0.0.1:8080/has-many-through
       dump(User::find(1)->tasks()->where('project_id',1)->get());
       dump(User::find(1)->projects()->first()->tasks);
       dump(Project::find(1)->tasks);
       dump(Task::find(1)->project());
});

Route::get('/many-to-many',function(){ //http://127.0.0.1:8080/many-to-many

    $user = User::find(1);
    dump($user->roles);
    foreach ($user->roles as $role){
        echo $role->pivot->created_at;
        // echo $role->created_at . '<br>';
        }
    $role = Role::find(1);
    dump($role->users);

});


Route::get('/polimorphic-one-to-one',function(){ // http://127.0.0.1:8080/polimorphic-one-to-one
        $image = Image::find(1);
        dump($image->imageable);
        dump(User::find(1)->image->url);
        dump(Post::find(1)->image->url);
        dump(User::find(1)->posts()->first()->image->url);
});


Route::get('/polimorphic-one-to-many',function(){ // http://127.0.0.1:8080/polimorphic-one-to-many
        
    $comment = Comment::find(1);
    dump($comment->commentable);
    dump(Video::find(1)->comments);
    
});


Route::get('/polimorphic-one-of-many',function(){ // http://127.0.0.1:8080/polimorphic-one-of-many
    
    dump(Video::find(1)->latestComment->commentable_id);
});


Route::get('/polimorphic-many-to-many',function(){ // http://127.0.0.1:8080/polimorphic-many-to-many
    dump(Video::find(1)->tags);
    dump(Post::find(1)->tags);

    dump(Tag::find(1)->posts);
    dump(Tag::find(1)->videos);
    dump(Tag::find(1)->videos()->where('title','Mollitia.')->first()->url);
});


Route::get('/quering-eloquent-select-basics',function(){ // http://127.0.0.1:8080/quering-eloquent-select-basics

    //!------------------------------
    //!  single result
    //!------------------------------        
    
    dump($user = User::find(1));
    dump(User::findOrFail(100));
    dump($user = User::select('name','email')->find(1));
    dump(User::where('email','like','mark.robel@%')->first()->email); // mixing with query builder
    dump(Task::where('status','completed')->first());
    dump(Task::where('project_id','>',3)->firstOrFail());
    dump(Post::where('user_id',1)->count());
    dump(Post::where('user_id',1)->max('likes')); // count, min, max, sum, avg


    //!------------------------------
    //!  many results
    //!------------------------------        
    
    dump(User::all()); // lazy relations
    dump(Task::where('status','completed')
    ->orderBy('name','desc')
    ->take(10)
    ->get());
    dump(User::addSelect([
        'last_order' => Order::select('number')
            ->whereColumn('user_id','users.id')
            ->orderByDesc('date')
            ->limit(1)
    ])->get()); // select `users`.*, (select `number` from `orders` where `user_id` = `users`.`id` order by `date` desc limit 1) as `last_order` from `users`

    dump(User::orderByDesc( // get all users sorted by most liked post
        Post::select('likes')
            ->whereColumn('user_id','users.id')
            ->orderByDesc('likes')
            ->limit(1)
    )->get());

    dump(User::find(1)->posts()
        ->where('likes',0)
        ->orWhere('dislikes','>=',1)
        ->get()); // select * from `posts` where (`posts`.`user_id` = 1 and `posts`.`user_id` is not null and `likes` = 0 or `dislikes` >= 1) and `posts`.`deleted_at` is null

    dump(User::find(1)->posts()
        ->where(function(Builder $query){
            return $query->where('likes',0)
            ->orWhere('dislikes','>=',1);
        })
        ->get()); // select * from `posts` where `posts`.`user_id` = 1 and `posts`.`user_id` is not null and (`likes` = 0 or `dislikes` >= 1) and `posts`.`deleted_at` is null

    //!------------------------------
    //!  query relations
    //!------------------------------   
    
    $user = User::find(1);
    dump($user->posts()->where('likes','>',2)->get()); // get() all matching, first() one matching element 
    dump($user->posts()
        ->where(function(Builder $query){
            return $query->where('likes',0)
            ->orWhere('dislikes','>=',1);
        })->get()
    ); // select * from `posts` where `posts`.`user_id` = 1 and `posts`.`user_id` is not null and (`likes` = 0 or `dislikes` >= 1) and `posts`.`deleted_at` is null

    dump($posts = Post::withCount('comments')->get()); // withExists = `comments_exists =>1`

    foreach($posts as $post){
        echo $post->comments_count;
    }


    dump($posts = Order::withMin('invoice','total_items')->get());
    // withMin, withMax, withAvg, withSum, and withExists, Post::withSum('comments','votes') votes=column 
    dump(User::withSum('posts','likes')->get());


    dump(Post::select(['title','content'])
        ->withCount('comments')
        ->get());


    // * conditionally get models based on relation existence:

    dump(Post::has('comments')->get()); // Retrieve all posts that have at least one comment... 
    dump(Post::has('comments','>=',3)->get());

    dump(User::has('projects.tasks')->get()); // Retrieve users that have at least one project with task... , both must exist 

    dump(User::whereHas('projects',function(Builder $query){
            $query->where('name','likes','Dolor%');
    })->get()); // Retrieve users with at least one project containing word like Dolor%...
    dump(User::whereRelation('projects','name','like','Dolor%')->get()); // the same query as above

    dump(User::whereHas('projects',function(Builder $query){
        $query->where('name','like','Dolor%');
    },'>=', 10)->get()); // must be more or equal than 10 projects

    dump(Post::doesntHave('comments')->get()); // Retrieve all posts that do not have any comments... 

    dump(User::whereDoesntHave('projects.tasks', function(Builder $query){
        $query->where('name','like','Officia%');
    })->get()); // get users that do not have task name Officia%


    dump(User::whereDoesntHave('projects',function(Builder $query){
        $query->where('start_day','>','2022-08-15 22:16:29');
    })->get()); // get users that do not have start_day projects > '2022-08-15 22:16:29'

});


Route::get('/eloquent-collections',function(){ // http://127.0.0.1:8080/eloquent-collections
             //? if weh don't need to load relations then use db facade instead, which is faster than eloquent 
             //? memory consumption from high to low: get, cursor, lazy, chunk
             //? speed from high to low: get, lazy, cursor, chunk
             //? in most cases use get() or lazy()
             


    /**
     ** get() or all() used for small numbers of records, the fastest methods, it returns array so may take much memory, real life usage: all() if you need to populate a dropdown menu with a list of all countries, which is unlikely to have a very large dataset, get() if you are fetching all orders placed in the last 7 days to display in a table on an admin dashboard, send notification emails to one or several users 
     */
    $names = User::all()->reject(function(User $user){
        return $user->email === 'pweissnat@example.org' ;
    })->map(function (User $user){
        return $user->name;
    });
    dump($names);

    /***
     ** cursor() for large amount of records usally takes low memory but can take much exectues query only if we loop through, eager loading not possible, real life usage: when individual emails require unique processing and no batching is needed (different text, attachments, or recommendations)
     */
    $users = User::cursor()->filter(function(User $user){ // get all users
            return $user->id > 500;
    }); // In this example, the fillter callback is not executed until we actually iterate over each user individually, allowing for a drastic reduction in memory usage 
    // dump($users);
    foreach ($users as $user){
        dump($user);
    }

    /**
     * * chank() for large amount of records for lower memory usage, saves to array, saves memory the most , for batch processing like sending emails or updating records, real like usage: if you neet to send promotional emails to 500,000 users - almost the same emails
     */
    
    User::chunk(200,function ($users){
        foreach($users as $user){
            dump($user);
            // take 200 records and proceed, but do not update, for update chunkById()
        }

    });

    /**
     * * lazy() for large amount of records, better than cursor() because enables eager loading, faster than chunk(), loads to chunks and then processes individually, real life usage: email recomendation campaign requires quering multiple tables like order history etc.
     */

    foreach(Task::lazy(20) as $task){ // default 1000 records per chunk lazy()
        dump($task);
        // do no save date here, similar to chunk() but not using array, for update use lazyById()

    }


});




Route::get('/quering-eloquent-lazy-eager-loading',function(){ // http://127.0.0.1:8080/quering-eloquent-lazy-eager-loading 
    
    dump($users = User::all()); // lazy loaded
    foreach($users as $user){
        dump($user->posts);
    }
        if(true){
            $users->load('passport','posts'); //  eager loaded (true) ??
            $users->load(['passport','posts' => fn($query)=>$query->where('likes','>',10)]);
        }
        $users->load('passport','posts');  
        


        echo '===================================================================<br>';
    // foreach($users as $user){
    //     dump($user->posts);
    // }

    // dump(User::with(['passport','posts'])->get()); // eager loaded relations
    // dump(User::with('posts.image')->get());
    dump(User::with(['posts'=>function($query){
        $query->where('title','like','Pigeon%');
    }])->get()); // get all users, load posts where title like ... 

});

Route::get('/quering-eloquent-select-polimorhpic',function(){ // http://127.0.0.1:8080/quering-eloquent-select-polimorhpic 
    
    dump(Comment::whereHasMorph(
        'commentable',
        [Post::class,video::class],
        function(Builder $query){
            $query->where('title','like','Dolorum.%'); // refers to posts or videos tables, in both must be title column
        }
    )->get()); // Retrieve comments associated to posts or videos with a title like Excepturi% ...

    dump(Comment::whereMorphRelation('commentable',[Post::class,Video::class], 'title','like', 'Dolorum.%')->get()); // the same as above

    dump(Comment::whereDoesntHaveMorph(
        'commentable',
        Post::class,
        function(Builder $query){
            $query->where('title' ,'like','March%');
        }

    )->get()); // Retrieve comments associated to posts with a title not like March% ... 

    dump(Comment::with([
        'commentable' => function($morphTo){
            $morphTo->constrain([
                Post::class => function ($query){
                    $query->whereNull('deleted_at');
                },
                Video::class => function ($query){
                    $query->whereNotNull('url');
                }
            ]);
        }
    ])->get()); // In this example, Eloquent will only eager load posts that have not been soft deleted and videos that have a url value not null.
   
});


Route::get('/querying-eloquent-insert',function(){ // http://127.0.0.1:8080/querying-eloquent-insert

    //!------------------------------
    //!   has one, has many
    //!------------------------------ 
    dump(
        $video = Video::create([  // set $fillable first on model
            'title' => 'vidoe title',
            'url' => 'url'
        ])
    );

    $comment = new Comment([  // set $fillabel first on model
        'body' => 'commnent body'
    ]);

    dump($video->comments()->save($comment)); 

    dump($video->comments()->create(['body' => 'comment body']));

    dump(
        $video->comments()->saveMany([
            new Comment(['body' => 'comment body 2']),
            new Comment(['body' => 'comment body 3']),

        ])
    );


    //!-------------------------------------------
    //!   inverse has one, has many (belongs to)
    //!-------------------------------------------

    dump(
        $user = User::create([
            'name' => 'JOhn',
            'email' => 'JOhn1@doe.com',
            'password' => 'password',
        ])
    );

    $passport = new Passport([
        'expiry_date' => now()->addYear(),
        'issuing_country' => 'usa',
        'passport_number' => '532fdf'
    ]);

    dump($passport->user()->associate($user)); // for belongs to relationships

    $passport->save();


    $passport = Passport::find(6);
    $passport->user()->dissociate(); // but works only if foreign key is nullable()
    $passport->save();


    //!-------------------------------------------
    //!   many to many
    //!-------------------------------------------


    $user = User::find(1);
    // dump($user->roles()->attach(4));
    // $user->roles()->detach(4);
    $user->roles()->sync([2,4]); // after this operaion is complete, only the IDs in the given array will exist in the intermediate table

    //!-------------------------------------------
    //!   json
    //!-------------------------------------------
        
    $post = Post::find(1);
    dump($metadata = $post->metadata);

    $metadata['tags'][] = 'eloquent';

    $post->metadata = $metadata;

    $post->save();

});

Route::get('/querying-eloquent-update',function(){ // http://127.0.0.1:8080/querying-eloquent-update

    dump(
        User::where('name', 'JOhn')
            ->where('email', 'new@new.com') // and where
            ->update([
                'email' => 'new@new.com'
            ])
    );

    dump(
        User::updateOrCreate(
           [ 'email' => 'new@new.com'], // if record is found then update from second array, if not found then create it
            ['name' => 'updateOrCreateNew']
        )
    ); //   select * from `users` where (`email` = 'new@new.com') limit 1 ,   update `users` set `name` = 'updateOrCreateNew1', `users`.`updated_at` = '2026-09-14 01:50:58' where `id` = 6

    dump(
        User::upsert(
            [ // also update or create, but for many records
                ['email' => 'selmer33@example.com', 'name' => 'ahmed' , 'password' =>'password'], // values to insert or update
                ['email' => 'tcummerata@example.org', 'name' => 'ayman' , 'password' =>'password'], // values to insert or update
            ],
            ['email'], // columns for checking if record already exists, should have unique indexes or primary
            ['name'] // colums to update if matching record exists in the database
        )
    );


    // //!-------------------------------------------
    // //!   json
    // //!-------------------------------------------

    $post = Post::find(1);
    $metadata = $post->metadata;
    $metadata['author'] = 'ahmed';
    $post->metadata = $metadata;
    $post->save();

});


Route::get('/querying-eloquent-delete',function(){ // http://127.0.0.1:8080/querying-eloquent-delete
    dump(
        Video::where('title','')->delete()
    );

    video::truncate();


    $post = Post::find(1);
    $metadata  = $post->metadata;
    unset($metadata['author']);
    $post->metadata = $metadata;
    $post->save();

});

Route::get('/query-builder-select',function(){ // http://127.0.0.1:8080/query-builder-select

    //? dumping queries
    DB::table('users')->where('votes','>',100)->dump(); // even with non existing column
    DB::table('users')->where('votes','>',100)->dumpRawSql(); // without dumping bindings

    //? select singel result
    dump(
        DB::table('users')->where('name','ahmed')->value('email') // returns value of column
    );
    dump(DB::table('users')->find(3)); // finds by id
    dump(DB::table('users')->first()); 

    //? select many results
    dump(DB::table('users')->get()); // all users
    dump(DB::table('users')->pluck('email')); // table with emails
    dump(DB::table('users')->pluck('email','name')); // "ahmed" => "Dr. Bertha Abshire Jr."
    dump(
        DB::table('users')
        ->select('name','email as user_email')
        ->get()
    );
    dump(DB::table('users')->distinct()->get());
    dump(DB::table('users')->select('name')->addSelect('email')->get());

});

Route::get('/query-builder-where',function(){ // http://127.0.0.1:8080/query-builder-where

    //!-------------------------------------------
    //!    AND where
    //!-------------------------------------------

    // dump(
    //     DB::table('users')->where('name','ahmed')->first()
    // );

    // dump(
    //     DB::table('posts')
    //         ->where('likes','=',2)
    //         ->where('views','>',0)
    //         ->where('dislikes','<>',1) // dislikes not equal 1
    //         ->where('title','like','prizes%')
    //         ->get() // select * from `posts` where `likes` = 2 and `views` > 0 and `dislikes` <> 1 and `title` like 'prizes%'
    // );

    // dump(
    //     DB::table('posts')->where([
    //         ['likes','=',2],
    //         ['dislikes','<>',1]
    //     ])->get() // select * from `posts` where (`likes` = 2 and `dislikes` <> 1)
    // );

    // //!-------------------------------------------
    // //!    OR where
    // //!-------------------------------------------


    // dump(
    //     DB::table('posts')
    //         ->where('likes','>',1)
    //         ->orWhere('views','>',3)
    //         ->get() // select * from `posts` where `likes` > 1 or `views` > 3
    // );
    // dump(
    //     DB::table('posts')
    //         ->where('likes','>',1)
    //         ->orWhere(function($query){
    //             $query->where('title','like','Prizes$%')
    //             ->where('content','like','Queen%');
    //         })
    //         ->get() // select * from `posts` where `likes` > 1 or (`title` like 'Prizes$%' and `content` like 'Queen%')
    // );
    // dump(
    //     DB::table('posts')
    //         ->where('likes','>',1)
    //         ->where(function($query){
    //             $query->where('title','like','Prizes$%')
    //             ->orWhere('content','like','Queen%');
    //         })->get() // select * from `posts` where `likes` > 1 or (`title` like 'Prizes$%' and `content` like 'Queen%')
    // );
    // dump(
    //     DB::table('posts')
    //         ->whereNot(function($query){
    //             $query->where('views',0)
    //                 ->orWhere('likes','<',10);
    //         })->get() // select * from `posts` where not (`views` = 0 or `likes` < 10)
    // );


    //!-------------------------------------------------------
    //!     whereBetween, whereBetweenColumns, whereIn
    //!-------------------------------------------------------
    
    // dump(
    //     DB::table('posts')
    //         ->whereBetween('likes',[1,10])
    //         ->get()
    // );

    // dump(
    //     DB::table('posts')
    //         ->whereNotBetween('created_at',[now()->subYear(),now()->addyears(2)])
    //         ->get()
    // );
    // dump(
    //     DB::table('projects')
    //         ->whereBetweenColumns('created_at',['start_day','end_day'])
    //         ->get() // whereNotBetweenColumns also
    // );
    // dump(
    //     DB::table('users')
    //         ->whereIn('id',[1,2,3])
    //         ->get() // also whereNotIn
    // );
    // dump(
    //     DB::table('orders')
    //         ->whereIn('user_id',DB::table('users')->select('id')->whereNull('email_verifid_at'))
    //         ->get() // get orders where user is not verified
    // )
    
    
    //!-------------------------------------------------------
    //!         others
    //!-------------------------------------------------------   
    
    // dump(
    //     DB::table('orders')
    //         ->whereNull('updated_at')
    //         ->get()
    // ); //? ->whereNull('updated_at') -> whereNotNull('updated_at') ->whereDate('created_at','2016-12-31) ->whereMonth('created_at','12') ->whereDay('created_at','31') ->whereYear('created_at','2016') ->whereTime('created_at','=','11:20:45') ->whereColumn('updated_at','>', 'created_at')

    // dump(
    //     DB::table('users')
    //         ->whereExists(function($query){
    //             $query->select(DB::raw(1))
    //             ->from('orders')
    //             ->where('status',1)
    //             ->whereColumn('orders.user_id','users.id');
    //         })->get() // select * from `users` where exists (select 1 from `orders` where `status` = 1 and `orders`.`user_id` = `users`.`id`)  ,  get all users that have at least one order and its status is 1
    // );

    // dump(
    //     DB::table('users')->where(function($query){
    //         $query->select('views')
    //         ->from('posts')
    //         ->whereColumn('posts.user_id','users.id')
    //         ->orderByDesc('posts.created_at')
    //         ->limit(1);
    //     },'>',10)->get() // will retrieve all users who have a recent "post" viewed more that 10 
    // );
    // dump(
    //     DB::table('invoices')
    //         ->where('total_items', '<', function($query){
    //             $query->selectRaw('avg(i.total_items)')->from('invoices as i');
    //         })->get() // select * from invoices where `total_items` < (select avg(total_items) from `invoices` as `i`)  , select all invoices where product amount
    // );

    
    //!-------------------------------------------------------
    //!     where json type, whereFullText
    //!-------------------------------------------------------   
    
    // dump(
    //     DB::table('posts')
    //         ->whereJsonContains('metadata->tags','php 8') // tags is array. "tags":[...], you want to check if a JSON array contains a specific value
    //         ->get()
    // );

    // dump(
    //     DB::table('posts')
    //         ->where('metadata->author','John Doe') // author is single value, "author":"...", json type column
    //         ->get()
    // );
    
    // dump(
    //     DB::table('posts')
    //         // ->whereFullText('content','-Queen +"Alice"',['mode'=>'boolean'])
    //         // ->where('content','like' ,'%Queen%Alice%')
    //         // ->whereRaw("match (content) against ('+Queen +Alice' in boolean mode)")
    //         ->get()
    // );
                    
    //!-------------------------------------------------------
    //!     pesimistic locking
    //!------------------------------------------------------- 
    // TODO:
    // dump(
    //     DB::table('users')
    //         ->where('name','ahmed')
    //         ->sharedLock() // A shared lock prevents the selected rows from being modified until your transaction is committed, other processes can read but not update or delete
    //         ->first()
    // );

    // dump(
    //     DB::table('users')
    //         ->where('name','ahmed')
    //         ->lockForUpdate() // prevents the selected records from being modified or from being selected 
    //         ->first()
    // );

});

Route::get('/query-builder-aggregates',function(){ // http://127.0.0.1:8080/query-builder-aggregates

    dump(
        DB::table('users')->count(),
        DB::table('invoices')->sum('total_items')
    );
    dump(
        DB::table('orders')->max('number') // min
    );
    dump(
        DB::table('orders')
            ->where('status',1)
            ->avg('total_amount')
    );
	dump(
		DB::table('orders')->where('status',1)->exists(),
		DB::table('orders')->where('status',3)->doesntExist()

	);
    

});

Route::get('/query-builder-order-group-limit-offset',function(){ // http://127.0.0.1:8080/query-builder-order-group-limit-offset
	dump(
		DB::table('users')->skip(2)->take(3)->get(),
		DB::table('users')
			->offset(2)
			->limit(3)
			->get()
	);
	dump(
		DB::table('users')
			->inRandomOrder() // order by rand()
			->first()
	);

	dump(
		DB::table('posts')
		->orderBy('views','desc') // order of claused matters
		->orderBy('likes','asc')
		->get()
	);
	dump(
		DB::table('tasks')
			->selectRaw('status,count(id)')
			->groupBy('status')
			->get() // DB::statement("SET SQL_MODE=''");
	);
	dump(
		DB::table('orders')
			->selectRaw('count(id) as number_of_orders, user_id,status')
			->groupBy('user_id','status') // group by country, status, city = all combination
			->havingBetween('number_of_orders',[1,5]) // having()
			->get()
	);


});



Route::get('/query-builder-union',function(){ // http://127.0.0.1:8080/query-builder-union

	dump(
		DB::table('videos')
			->select('title')
			->union(DB::table('posts')->select('title')) // adds columns vertically (new rows)
			->get()
	);
	dump(
		DB::table('tasks')
			->where('status','completed')
			->union( // adds columns vertically
				DB::table('tasks')
				->where('status','started')
			)
			->get()
	);


});


Route::get('/query-builder-raw-expressions',function(){ // http://127.0.0.1:8080/query-builder-raw-expressions
    dump(
        DB::table('orders')
            ->select(DB::raw('count(*) as order_count,status'))
            ->where('status','<>',1)
            ->groupBy('status')
            ->having('order_count','<>',11) // having is for aggregate
            ->get()
    );
    // ->selectRaw('price * ? as price_with_tax' , [1.0825]),
    // ->whereRaw('price > IF(state = "TX",?,100)',[200]),
    // ->havingRaw('SUM(price) > ?',[2500])
    // ->orderByRaw('updated_at - created_at DESC')
    // ->groupByRaw('city,state') // instead of DB::raw

});


Route::get('/query-builder-joins',function(){ // http://127.0.0.1:8080/query-builder-joins
        
    dump(
        DB::table('videos')
            ->select('videos.title', 'users.name','tasks.name as name2')
            ->crossJoin('users')
            ->crossJoin('tasks')
            ->get()
    );
    dump(
        DB::table('users')
            ->join('passports','users.id','=','passports.user_id') // inner join, only matching records
            ->select('users.*','passports.issuing_country')
            ->get()
        );

    dump(
        DB::table('users')
            ->join('orders','users.id','=','orders.user_id')
            ->join('invoices','invoices.order_id' ,'=','orders.id')
            ->selectRaw('users.name, sum(invoices.total_items) as total')
            ->groupBy('users.name')
            ->get()
    );
    dump(
        DB::table('users')
            ->leftJoin('posts','users.id','=','posts.user_id')
            ->groupBy('users.id')
            ->selectRaw(' users.name, count(posts.id)')
            ->get()
    );
        dump(
        DB::table('users')
            ->leftJoin('posts','users.id','=','posts.user_id')
            ->get()->groupBy('name') // this is helper function is does not execute any query
    );
    dump(
        DB::table('users')
            ->rightJoin('posts','users.id', '=', 'posts.user_id') // all posts even even if there is no author
            ->get()

    );
    // dump(
    //     DB::table('users')
    //         ->join('team_user' ,function($join){
    //             $join->on('users.id','=','team_user.user_id')->orOn('users.id','=','team_user.team_id');
    //         })
    //         ->get()
    // );
    dump(
        DB::table('users')
            ->join('orders',function($join){
                $join->on('users.id','=','orders.user_id')->where('orders.user_id','>',3);
            })
            ->get()
    );
    $latestPosts = DB::table('posts')
            ->select('user_id',DB::raw('MAX(created_at) as last_post_created_at'))
            ->where('likes','>',1)
            ->groupBy('user_id');

    dump(
        $users = DB::table('users')
            ->joinSub($latestPosts, 'latest_posts',function(JoinClause $join){
                $join->on('users.id','=','latest_posts.user_id');
            })
            ->get() // select * from `users` inner join (select `user_id`, MAX(created_at) as last_post_created_at from `posts` where `likes` > 1 group by `user_id`) as `latest_posts` on `users`.`id` = `latest_posts`.'user_id`
    );

});

Route::get('/query-builder-conditional-clauses',function(){ // http://127.0.0.1:8080/query-builder-conditional-clauses

    $team_id = 0; // when true then execute where clause
    dump(
        DB::table('users')
        ->when($team_id, function($query,$team_id){
            $query->where('current_team_id',$team_id);
        })
        ->get()
    );

    $sortBy = 'views';
    dump(
        DB::table('posts')
            ->when($sortBy, function($query,$sortBy){ // execute when $sortBy = true
                $query->orderBy($sortBy);
            }, function($query){
                $query->orderBy('likes'); // execute when $sortBy = false
            })->get()
    );
    $sortBy = '';
    dump(
        DB::table('users')
            ->when($sortBy, function($query,$sortBy){
                $query->orderBy($sortBy);},
                function($query){
                    $query->orderBy('created_at');}
            )->get()
           
    );

    });


Route::get('query-builder-chunks',function(){ // http://127.0.0.1:8080/query-builder-chunks
    // dump(
    //     DB::table('comments')->orderBy('id')->chunk(50,function($comments){ // here do not save to database
    //         foreach($comments as $comment){
    //             dump($comment->id);
    //         }
    //     })

    // );
    // dump(
    //     DB::table('tasks')->where('status','completed')
    //         ->chunkById(50,function($tasks){
    //             foreach ($tasks as $task) {
    //                 DB::table('tasks')
    //                     ->where('id',$task->id)
    //                     ->update(['status'=>'started']);
    //             }
    //         })
    // );

    dump(
        DB::table('tasks')->orderBy('id')->lazy()->each(function($task){
            dump($task->id);
        })
    );
            
});


Route::get('/query-builder-insert', function(){ // http://127.0.0.1:8080/query-builder-insert

    // dump(
    //     DB::table('users')->insert([
    //         ['email' => 'kayla@example.com','name'=> 'name','password'=>'should be hashed'],
    //         ['email' => 'kayla@exadsdmple.com','name'=> 'name','password'=>'should be hashed'],
    //     ])
    // );
    // dump(
    //     DB::table('users')->insertGetId(
    //         ['email'=>'john1@example.com','name'=>'name', 'password' => Hash::make('password')],

    //     )
    // );
    dump(
        User::upsert([ // update or create, for many records
            ['email' => 'shanie03@example,org','name' => 'Miguel Sipes', 'password'=>'###'], // values to insert or update
            ['email'=>'john1@example.com', 'name' =>'name upsert', 'password' =>'###'] // values to insert or update 
        ],
        ['email'], // columns for checking if record already exists, should have unique indexes or primary
        ['name'], // columns to update if matching record exists in the database
        )
    );

});

Route::get('query-builder-update',function(){ // http://127.0.0.1:8080/query-builder-update
    dump(
        DB::table('users')
            ->where('id',1)
            ->update(['name'=>'Patrick'])       
    );
    dump(
        DB::table('users')
            ->updateOrInsert(
                ['email'=>'john@example.com','name' =>'John'],
                ['password'=>'pasdegsssssss'] // if the record exists, it will be updated with the values in the second argument

            )
    );

    dump(
        DB::table('posts')
            ->where('id',1)
            ->update(['metadata->author'=> 'John'])
    );
    
    dump(
        DB::table('posts')->where('id',1)->increment('likes',100),
        DB::table('posts')->decrement('likes',5)
    );
});

Route::get('query-builder-delete',function(){ // http://127.0.0.1:8080/query-builder-delete
    // dump(
    //     DB::table('passports')->where('id','>',4)->delete(),
    //     DB::table('passports')->delete()
    // );
    // DB::table('passports')->insert(['expiry_date' => now()->addYear(),'issuing_country'=>'usa','passport_number'=>'532fdf','user_id'=>1]);
    // dump(
    //    DB::table('passports')->truncate() // resets the auto-incrementing Id to zero
    // );
});

Route::get('/accessors-mutators',function(){ // http://127.0.0.1:8080/accessors-mutators

    
    // dump(
    //     User::find(2)->name
    // );
    // dump(
    //     User::create([
    //         'name' =>'Will',
    //         'email' => 'will@com.com',
    //         'password' => 'password'
    //     ])
    // );
    // dump(
    //     User::find(1)->toArray(),
    //     User::find(1)->toJson()
    // );
    dump(
        User::select([
            'users.*',
            'last_posted_at' => Post::selectRaw('MAX(created_at)')
                ->whereColumn('user_id','users.id')
        ])->withCasts([
            'last_posted_at' => 'datetime:Y/m-d'
        ])->get()->toArray()
    );

});


Route::get('/pagination',function(){ // http://127.0.0.1:8080/pagination

    // $comments = DB::table('comments')->paginate(15); //offset clause
    // $comments = DB::table('comments')->simplePaginate(15); // only next previous links without numbered pages
    $comments = DB::table('comments')->orderBy('id')->cursorPaginate(15);
    $comments->appends(['sort'=>'votes']); // sort=votes 

    return view('testviews.pagination.paginate', compact('comments'));

});



Route::get('/redis',function(){ // http://127.0.0.1:8080/redis

    // strings
    // $id = 1;
    // $result = Redis::set('key:'.$id =1, '10');
    // dump(Redis::get('key:'.$id));
    // dump(Redis::exists('key:'.$id));
    // dump(Redis::incr('key:'.$id));
    // dump(Redis::decr('key:'.$id));

    //? lists
    dump(Redis::rpush('data','pvalue'));
    dump(Redis::llen('data'));
    dump(Redis::lrange('data',0,-1));
    dump(Redis::lpop('data')); // rpop
    dump(Redis::lrange('data',0,2)); // start at zero, end at 2
    dump(Redis::del('data'));
});

Route::get('/authentication',function(Request $request){ // http://127.0.0.1:8080/authentication
            
    // dump(Auth::user());
    // dump($request->user());
    if(Auth::check()){
        dump('the user is logged in');
    }
    dump('protected area');

})->middleware('auth:web'); // web guard ,, you can check auth file to see guards 


Route::get('/http-authentication',function(Request $request){ // http://127.0.0.1:8080/http-authentication 
    dump('Only authenticated users may access this route...');

})->middleware('auth.basic');


    //!-------------------------------------------------------
    //!     register
    //!------------------------------------------------------- 



Route::get('/auth-manually-register-form',function(Request $request){ // http://127.0.0.1:8080/auth-manually-register-form
   if (headers_sent($file, $line)) {
        dd("Output started at: $file : $line");
    }
    return view('testviews.auth-manually.register');
  

});
Route::post('/auth-manually-register-post',function(Request $request){
    $request->validate([
        'name'=> ['required','string','max:200'],
        'email'=> ['required','email','max:200'],
        'password'=> ['required','string','min:8','confirmed'],

    ]);
    $user = User::create([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'password' => Hash::make($request->input('password'))
    ]);
    Auth::login($user);
    
    return redirect()->route('protected_route');


})->name('register-user-manually-post');

Route::get('/protected_route',function(){ //http://127.0.0.1:8080/protected_route
    
    if(Auth::check()){
        echo 'this user is login';
    }
    echo '<b>protected content</b> <a href="/logout-manually">logout</a>';
})->middleware('auth')->name('protected_route');

Route::get('logout-manually',function(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');

});


    //!-------------------------------------------------------
    //!     login
    //!------------------------------------------------------- 

Route::get('login-manually-view',function(Request $request){ // http://127.0.0.1:8080/login-manually-view
    return view('testViews.auth-manually.login');
});



Route::post('login-manually-post',function(Request $request){
    // $credentials = $request->validate([
    //     'email'=> ['required','email'],
    //     'password'=> ['required'],

    // ]);
    // if(Auth::attempt($credentials)){ //! option 1

    // if(Auth::attempt(['email'=>$request->input('email'),'password' => $request->input('password'),'active' => 1])){ //! option 2

     if(Auth::attempt(['email'=>$request->input('email'),'password'=> $request->input('password')], $remember = true)){ //! option 3


        $request->session()->regenerate();
        return redirect()->intended('auth-manually-protected-route');
    }
    return back()->withErrors([
        'email' =>'the provided credentials do not match our records.',    
    ])->onlyInput('email');

})->name('login-user-manually-post');



//comment before start

Route::get('spa-auth',function(){ //http://127.0.0.1:8080/spa-auth
    return view('testViews.spa-auth.index');
});


















// __FALLBACK_ROUTE__ if used, should be at the end of this file
// Route::fallback(function(){ // http://127.0.0.1:8080/not-existing-url
//     return 'url path does not exist';
// });



require __DIR__.'/auth.php';

require __DIR__.'/settings.php';
