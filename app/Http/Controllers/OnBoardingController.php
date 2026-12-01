<?php

namespace App\Http\Controllers;

class OnBoardingController extends Controller
{
    //
    public function index($locale)
    {
        return view('onboard.index');
    }

    public function done($locale)
    {

        return view('onboard.complete');
    }
}
