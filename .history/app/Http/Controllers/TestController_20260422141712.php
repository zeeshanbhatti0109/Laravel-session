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

    public function storeSession(Request $request)
    {
        $request->session(['name' => 'Zeeshan Shani']);
        $request->session()->put('zeeshan', 'software developer');

        return redirect('/');
    }

    public function deleteSession()
    {
        session()->forget('name');
        session()->forget('zeeshan');
        return redirect('/');
    }
}
