<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index () {
        $name = 'jama';

        return view('welcome' , ['name' => $name]);
    }

    public function about() {
        $students = [
            ['name' => 'mohamed' , 'address' => 'hargeisa' , 'age'=> 20],
            ['name' => 'jama' , 'address' => 'burco' , 'age'=> 25],
            ['name' => 'aamina' , 'address' => 'boorama' , 'age'=> 19],
        ];
        return view('about' , ['students' => $students]);
    }
}
