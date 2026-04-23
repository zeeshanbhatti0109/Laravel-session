<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $value = session()->all();
        dd($value);
        // $value = session()->except(['name','zeeshan']);
        // $value = session()->only(['name','zeeshan']);
        // dd($value);

        // $value= Session()->get('name');
        // $value = session('name',"hello");
        // echo $value;

        // if (session()->has('learning')) {
        //     $value = Session()->get('learning');
        //     echo $value;
        // } else {
        //     echo "this key is not existed";
        // }
    }

    public function storeSession(Request $request)
    {
        session([
            'name' => 'Zeeshan Shani',
            'zeeshan' => 'software developer',
            'learning' => 'Hibit Tech',
        ]);

        session()->regenerate();
        // session()->decrement('alphabet',$alphabet = 3);
        // session()->increment('alphabet',$alphabet = 3);


        // $request->session()->put('zeeshan', 'software developer');

        return redirect('/');
    }

    public function deleteSession()
    {
        session()->flush();
        session()->invalidate();


        // session()->forget(['name','zeeshan']);

        return redirect('/');
    }
}
