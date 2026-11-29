<?php
namespace App\View\Composers;

use Illuminate\View\View;

class TestComposer // our own class created manaully, creates common data for view
{
    /**
     *  Bing data to the view .
     */
   
    public function compose(View $view): void{
        $view->with('key_for_class_based_composer','value-for-class-based-composer');
    }
}