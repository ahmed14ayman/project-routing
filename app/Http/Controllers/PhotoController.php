<?php

namespace App\Http\Controllers;

use App\Interfaces\ExampleInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Override;

class PhotoController extends Controller implements HasMiddleware
{
    public function __construct(protected ExampleInterface $service)
    {
        
    }
    #[Override]
    public static function middleware():array
    {
    //    return [
    //     // 'auth'
    //     new Middleware('auth', only: ['create'],except:['index'])
    //    ];

    return [
        function (Request $request,Closure $next ){
            if($request->input('token') !== 'my-secret-token'){
                return redirect('home');
            }
            return $next($request);
        }
    ];
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return $this->service->methodThatShouldBeImplemented();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return 'create';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        return 'store';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return 'show';
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        return 'edit';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        return 'update';
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        return 'destroy';
    }
}
