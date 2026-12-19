<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
class PengajuanController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pagePengajuanPenelitian()
    {
        return view('pages.backend.dosen.penelitian');
    }

    public function pagePengajuanPkm()
    {
        return view('pages.backend.dosen.pkm');
    }

    public function pengajuanPenelitian(Request $request)
    {
        $validated = $request->validate([
            'judul'       => 'required|unique:pengajuan,judul',
            'tgl_mulai'   => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'id_mhs'      => 'required|array',
            'id_mhs.*'    => 'required|distinct',
        ], [
            'judul.required'       => 'Judul Penelitian harus diisi.',
            'judul.unique'         => 'Judul Penelitian ini telah terdaftar.',
            
            'tgl_mulai.required'   => 'Tanggal Mulai Penelitian harus diisi.',
            'tgl_mulai.date'       => 'Format Tanggal Mulai tidak valid.',
            
            'tgl_selesai.required' => 'Tanggal Selesai Penelitian harus diisi.',
            'tgl_selesai.date'     => 'Format Tanggal Selesai tidak valid.',
            'tgl_selesai.after_or_equal' => 'Tanggal Selesai harus sama atau setelah Tanggal Mulai.',
            
            'id_mhs.required'      => 'Mahasiswa harus dipilih.',
            'id_mhs.array'         => 'Data mahasiswa harus dalam format array.',
            'id_mhs.*.required'    => 'Mahasiswa harus dipilih.',
            'id_mhs.*.distinct'    => 'Tidak boleh ada mahasiswa yang dipilih lebih dari sekali.',
        ]);

        $result = Pengajuan::ajuanData($validated);

        if (isset($result['error'])) {
            return response()->json(['message' => 'Error: ' . $result['error']], 500);
        }

        return response()->json([
            'message' => 'Berhasil melakukan Pengajuan Penelitian',
            'data'    => $result
        ], 201);
    }

    
}
