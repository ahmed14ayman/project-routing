<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ExampleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $param = null): Response
    {
        // echo $param;
        // // if($request->input('token') !== 'my-secret-token'){
        // //    return redirect('home');
        // // } // before request is handled by the application.
        // // return $next($request);

        // $response = $next($request);
        //  if($request->input('token') !== 'my-secret-token'){
        //      return redirect('home');
        //  } // after request is handled by the application, we can manipulate response
        //  $response->headers->set('X-App-Message', 'Hello World');
        //  return $response;
        if ($locale = $request->route('locale')){

        }else{
            $locale = $request->session()->get('app_locale');
        }

        if($locale){
            App::setlocale($locale);
            URL::defaults(['locale'=>$locale]);
        }

        return $next($request);
    }
}
