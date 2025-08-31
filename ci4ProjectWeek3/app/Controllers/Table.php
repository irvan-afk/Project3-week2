<?php

namespace App\Controllers;

class Table extends BaseController{
    public function PrintTable(): string {
        return view('TableHTML');
    }

}