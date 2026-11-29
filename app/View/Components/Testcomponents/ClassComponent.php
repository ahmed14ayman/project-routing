<?php

namespace App\View\Components\Testcomponents;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;


//class component we can use if we need some external dependency inside component
class ClassComponent extends Component

{
  public $fromclasscomponent ; // $alerType = <x-alert alert-type="danger" /> 
    public function __construct()
    {
         
        $this->fromclasscomponent = 'can be data from service, we can use dependency injection in the constructor';
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {  
        return view('components.testcomponents.class-component');
    }
    
    public function shouldRender(): bool
    {
        return $this->fromclasscomponent !== ''; // if we want to conditionally render component or not, we can use this method
    }
  
}
