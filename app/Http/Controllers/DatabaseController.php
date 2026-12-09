<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DatabaseController extends Controller
{
    public function index(): View
    {
        return view('database.index');
    }
}
