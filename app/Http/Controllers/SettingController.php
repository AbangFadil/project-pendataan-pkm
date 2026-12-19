<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageStgUser()
    {
        return view('pages.backend.admin.stg_user');
    }

    public function pageStgAksesUser()
    {
        return view('pages.backend.admin.stg_akses_user');
    }
}
