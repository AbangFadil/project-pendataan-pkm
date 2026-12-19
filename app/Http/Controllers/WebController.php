<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    //Halaman Home
    public function pageHome()
    {
        return view('pages.web.home');
    }

    //Halaman Tentang Kami
    public function pageTentangKami()
    {
        return view('pages.web.tentang_kami');
    }

    //Halaman Berita dan Pengumuman
    public function pageBeritaDanPengumuman()
    {
        return view('pages.web.berita_dan_pengumuman');
    }

    //Halaman Roadmap
    public function pageRoadmap()
    {
        return view('pages.web.roadmap');
    }
}
