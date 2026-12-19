<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class RekapPendataanController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageRekapDataPenelitian()
    {
        return view('pages.backend.dosen.rekap_penelitian');
    }

    public function pageRekapDataPkm()
    {
        return view('pages.backend.dosen.rekap_pkm');
    }

    public function tableRekapDataPenelitian(Request $request)
    {
        $penelitian = \DB::select("SELECT pj.id_ajuan,pj.tgl_mulai,pj.tgl_selesai,pj.surat_tugas,pl.judul,dd.nama,
                                        pj.tgl_pengajuan,pj.judul,pj.status
                                    FROM pengajuan as pj
                                    LEFT JOIN penelitian as pl ON pl.id_ajuan = pj.id_ajuan
                                    LEFT JOIN dm_dosen as dd ON dd.id_dsn = pj.id_dsn
                                    WHERE pj.deleted_at is null AND jns_pengajuan='Penelitian' ");

        return Datatables::of($penelitian)
            ->addIndexColumn()
            ->editColumn('tgl_pengajuan', function ($row) {
                // Menggunakan helper tanggalIndonesia untuk mengubah format tanggal
                return tanggalIndonesia($row->tgl_pengajuan);
            })
            ->rawColumns(['tgl_pengajuan'])
            ->make(true);
    }

    public function tableRekapDataPkm(Request $request)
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
