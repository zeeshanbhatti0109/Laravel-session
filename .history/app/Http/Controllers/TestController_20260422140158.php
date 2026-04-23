<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $value = session()->all();
        dd($value);

        // $value= Session()->get('name');
        // $value = session('name');
        // echo $value;
    }

    public function storeSession()
    {
        session(['name' => 'Zeeshan Shani']);
    }

    public function deleteSession() {
        session()->forget('name');
    }
}
