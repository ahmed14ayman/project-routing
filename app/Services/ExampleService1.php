<?php
namespace App\Services;

class ExampleService1
{
    // public function __construct(protected ExampleService2 $service2) //if we explicitly pass here ExampleService2 $service2 then we do not need to service provider, Laravel will use the simple dependency injection, service provider is useful for binding interfaces to container , packages (bind to container) or singletons 

    public function __construct(protected $service2)
    {
    //echo 'ExampleService1 constructor executed: resloved from container (new instance) <br>';
       $this->service2 = $service2;
    }
    public function service1Method()
    {
        return 'method from service 1 executed and ' . $this->service2->service2Method();
    }
}