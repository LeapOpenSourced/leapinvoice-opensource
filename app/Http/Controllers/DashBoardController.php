<?php

namespace App\Http\Controllers;

class DashBoardController extends Controller
{
    //

    public function index($locale)
    {
        $user = auth()->user();

        return view('dashboard');
    }
}
