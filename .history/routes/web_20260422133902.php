<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $value = session()->all();
    echo "<pre> 
            print_r($value);
        </pre>";
});
