<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

class CustomException extends Exception
{
    // // optional function
    // public function report(){ // is called automatically when CustomException is thrown, is used if you want to do some, additional logging (e.g. send error to slack), if commented out then to the default log
    //     Log::channel('mycustomlog')->warning('message');
    // }

    // // optional function
    // public function render(){ // is called automatically when CustomException is thrown, is used if you want to redirect back or return custom view for error
    //     return response()->view('testViews.errors.customexception', $dataToView = ['error' => $this->getMessage()], 500);
    // }
}
