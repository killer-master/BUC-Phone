<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function store()
    {
        return view('store');
    }

    public function contact()
    {
        return view('contact');
    }
}
