<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    //
    public function index($locale)
    {
        return view('admin.index');
    }
}
