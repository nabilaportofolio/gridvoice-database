<?php

namespace App\Http\Controllers;

use App\Services\CreatorDirectory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CreatorDirectory $directory): View
    {
        return view('dashboard.index', [
            'dashboardData' => $directory->dashboardData($directory->records(), now('Asia/Jakarta')->toDateString()),
        ]);
    }
}
