<?php

namespace App\Services;

use App\Interfaces\ExampleInterface;


class ExampleServiceImplemetingInterface1 implements ExampleInterface
{
    public function methodThatShouldBeImplemented()
    {
        return 'first implementation';
    }
}