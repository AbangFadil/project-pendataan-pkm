<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageDashboard()
    {
        return view('pages.backend.admin.dashboard');
    }
}
