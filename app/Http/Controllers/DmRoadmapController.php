<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
class DmRoadmapController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageDmRoadmap()
    {
        return view('pages.backend.admin.dm_roadmap');
    }

    public function tableDmRoadmap(Request $request)
    {
        $dm_roadmap = \DB::select("SELECT id_rm,jenis,status
                                FROM dm_roadmap
                                WHERE deleted_at is null");
        return Datatables::of($dm_roadmap)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                $btn = '';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }
}
