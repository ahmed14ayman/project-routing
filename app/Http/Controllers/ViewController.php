<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;

// use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function basics($name,$id){
       return view('testviews.views.basics',['name'=>$name,'id'=>$id,'script'=>'<script>alert(1)</script>']); 
    }
    public function workwithhtml(){
        return view('testviews.views.workwithhtml');
    }
    public function viewcomposer(){
        return view('testViews.views.viewcomposer') ; // view file path will be used to specify view that has common data from composer
    }
    public function anonymouscomponents()// __ANONYMOUS_COMPONENTS__
    {
      return view('testViews.views.view-including-anonymous-component');

    }
    public function classComponents(){
        return view('testViews.views.view-including-class-component');
    }

    public function layouts(){
       return view('testviews.views.testing-component-layouts'); // testing component layouts
    }
    public function inheritancelayouts(){
        return view('testviews.views.testing-inheritance-layouts'); // testing inheritance layouts
    }

    public function localization($locale = 'en'){

        App::setLocale($locale);

        return view('testviews.localization.localization');
    }
}
