<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // $value = session()->all();
    // dd($value);

    // $value= Session()->get('name');
    $value= Session('name');
    echo $value;
});

Route::get('/session-stored', function(){
    Session(['name'=> 'Zeeshan Shani']);
});