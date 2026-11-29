<div>
    <h1> Custom 404 page </h1>
    <h2>{{ $exception->getMessage() }}</h2>
    resources/views/errors/404.blade.php 
    <p> if Route::fallback() defind then it won't work for 404 error </p>
</div>