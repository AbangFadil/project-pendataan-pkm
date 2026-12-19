<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class PendataanController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function pageDataPenelitian()
    {
        return view('pages.backend.admin.data_penelitian');
    }

    public function pageDataPkm()
    {
        return view('pages.backend.admin.data_pkm');
    }

    public function tableDataPenelitian(Request $request)
    {
        $penelitian = \DB::select("SELECT pj.id_ajuan,pj.tgl_mulai,pj.tgl_selesai,pj.surat_tugas,pl.judul,dd.nama,
                                        pj.tgl_pengajuan,pj.judul,pj.status
                                    FROM pengajuan as pj
                                    LEFT JOIN penelitian as pl ON pl.id_ajuan = pj.id_ajuan
                                    LEFT JOIN dm_dosen as dd ON dd.id_dsn = pj.id_dsn
                                    WHERE pj.deleted_at is null AND jns_pengajuan='Penelitian' ");

        return Datatables::of($penelitian)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                $id_ajuan = \Crypt::encryptString($row->id_ajuan);
                $btn = '<div class="btn-group">
                            <button type="button" class="btn btn-primary btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-cog"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="">
                                <li><a class="dropdown-item modalDetail" href="javascript:void(0);" data-id="'.$id_ajuan.'"><i class="bx bx-detail"></i> Detail Pengajuan</a></li>
                            </ul>
                        </div>';
    
                return $btn;
            })
            ->editColumn('tgl_pengajuan', function ($row) {
                // Menggunakan helper tanggalIndonesia untuk mengubah format tanggal
                return tanggalIndonesia($row->tgl_pengajuan);
            })
            ->rawColumns(['aksi','tgl_pengajuan'])
            ->make(true);
    }

    public function tableDataPkm(Request $request)
    {
        $pkm = \DB::select("SELECT pj.id_ajuan,pj.tgl_mulai,pj.tgl_selesai,pj.surat_tugas,p.judul,dd.nama
                                    FROM pengajuan as pj
                                    LEFT JOIN pkm as p ON p.id_ajuan = pj.id_ajuan
                                    LEFT JOIN dm_dosen as dd ON dd.id_dsn = pj.id_dsn
                                    WHERE pj.deleted_at is null AND jns_pengajuan='pkm' ");
        return Datatables::of($pkm)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                $btn = '';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

}
