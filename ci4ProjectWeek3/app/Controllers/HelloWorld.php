<?php

namespace App\Controllers;

class HelloWorld extends BaseController{
    public function printHellWorld(): string{
        return view('PrintHelloWorld');
    }

    public function returnHelloWorld(): string{
        return "Hello World!";
    }
}
