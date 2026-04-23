<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $value = session()->all();
    dd($value);
});
