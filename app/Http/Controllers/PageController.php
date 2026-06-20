<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function faq2()
    {
        return view('faqs-2');
    }

    public function ourTeam()
    {
        return view('our-team');
    }

    public function contact()
    {
        return view('contact');
    }
}
