<?php

namespace App\Controllers;

class TableLoop extends BaseController{
    public function PrintTableLoop(): string{
        return view('TableLoop');
    }
}