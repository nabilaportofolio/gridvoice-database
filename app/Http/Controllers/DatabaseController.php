<?php

namespace App\Http\Controllers;

use App\Services\CreatorDirectory;
use Illuminate\View\View;

class DatabaseController extends Controller
{
    public function index(CreatorDirectory $directory): View
    {
        return view('database.index', ['creators' => $directory->records()]);
    }
}
