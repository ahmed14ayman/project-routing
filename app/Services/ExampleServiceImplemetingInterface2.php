<?php

namespace App\Services;

use App\Interfaces\ExampleInterface;


class ExampleServiceImplemetingInterface2 implements ExampleInterface
{
    public function methodThatShouldBeImplemented()
    {
        return 'second implementation';
    }
}