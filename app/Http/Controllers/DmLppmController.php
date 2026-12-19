<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\Lppm;
class DmLppmController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageDmLppm()
    {
        return view('pages.backend.admin.dm_lppm');
    }

    public function tableDmLppm(Request $request)
    {
        $dm_lppm = \DB::select("SELECT id_lppm,nidn,nama,jk,email,telp,alamat,status
                                FROM dm_lppm
                                WHERE deleted_at is null");
        return Datatables::of($dm_lppm)
        ->addIndexColumn()
        ->addColumn('aksi', function ($row) {
            $id_lppm = \Crypt::encryptString($row->id_lppm);
            $btn = '<div class="btn-group">
                    <button type="button" class="btn btn-primary btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-cog"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="">
                        <li><a class="dropdown-item modalDetail" href="javascript:void(0);" data-id="'.$id_lppm.'"><i class="bx bx-detail"></i> Detail Lppm</a></li>
                        <li><a class="dropdown-item modalUbah" href="javascript:void(0);" data-id="'.$id_lppm.'"><i class="bx bx-edit"></i> Ubah Lppm</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);" data-id="'.$id_lppm.'" id="hapusData"><i class="bx bx-trash"></i> Hapus Lppm</a></li>
                    </ul>
                    </div>';

            return $btn;
        })
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                $color = 'primary';
                $text = 'Aktif';
            }else{
                $color = 'warning';
                $text = 'Tidak Aktif';
            }
            return '<span class="badge bg-label-'.$color.' me-1">'.$text.'</span>';
        })
        ->rawColumns(['aksi','status'])
        ->make(true);
    }

    public function dataDmLppm(Request $request,$id = null)
    {
        try {
            $id_lppm = \Crypt::decryptString($id);

            $data = \DB::select("SELECT * FROM dm_lppm WHERE deleted_at is null AND id_lppm=$id_lppm ")[0];

            return response()->json(['data'=>$data,'id_lppm'=>$id]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function crudDmLppm(Request $request, $id = null)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'nidn'    => 'required|numeric|digits_between:8,12|unique:dm_lppm,nidn',
                'nama'   => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'jk'     => 'required|in:L,P',
                'email'  => 'required|email|unique:dm_lppm,email',
                'telp'   => 'required|numeric|digits_between:10,15',
                'alamat' => 'required|string|min:10|max:500',
            ], [
                'nidn.required'     => 'NIDN wajib diisi.',
                'nidn.numeric'      => 'NIDN harus berupa angka.',
                'nidn.digits_between' => 'NIDN harus terdiri dari 8 sampai 12 digit.',
                'nidn.unique'       => 'NIDN sudah terdaftar.',
            
                'nama.required'    => 'Nama wajib diisi.',
                'nama.string'      => 'Nama harus berupa teks.',
                'nama.max'         => 'Nama tidak boleh lebih dari 255 karakter.',
                'nama.regex'       => 'Nama hanya boleh berisi huruf dan spasi.',
            
                'jk.required'      => 'Jenis kelamin wajib dipilih.',
                'jk.in'           => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            
                'email.required'   => 'Email wajib diisi.',
                'email.email'      => 'Format email tidak valid.',
                'email.unique'     => 'Email sudah terdaftar.',
            
                'telp.required'    => 'Nomor telepon wajib diisi.',
                'telp.numeric'     => 'Nomor telepon harus berupa angka.',
                'telp.digits_between' => 'Nomor telepon harus terdiri dari 10 sampai 15 digit.',
            
                'alamat.required'  => 'Alamat wajib diisi.',
                'alamat.string'    => 'Alamat harus berupa teks.',
                'alamat.min'       => 'Alamat minimal harus 10 karakter.',
                'alamat.max'       => 'Alamat tidak boleh lebih dari 500 karakter.',
            ]);
    
            $result = Lppm::tambahData($validated);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Lppm berhasil ditambahkan',
                'data'    => $result
            ], 201);

        } elseif ($request->isMethod('put')) {
            $id_lppm = \Crypt::decryptString($id); 
            // Validasi input
            $validated = $request->validate([
                'nidn'    => "required|numeric|digits_between:8,12|unique:dm_lppm,nidn,$id_lppm,id_lppm",
                'nama'   => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'jk'     => 'required|in:L,P',
                'email'  => "required|email|unique:dm_lppm,email,$id_lppm,id_lppm",
                'telp'   => 'required|numeric|digits_between:10,15',
                'alamat' => 'required|string|min:10|max:500',
            ], [
                'nidn.required'     => 'NIDN wajib diisi.',
                'nidn.numeric'      => 'NIDN harus berupa angka.',
                'nidn.digits_between' => 'NIDN harus terdiri dari 8 sampai 12 digit.',
                'nidn.unique'       => 'NIDN sudah terdaftar.',

                'nama.required'    => 'Nama wajib diisi.',
                'nama.string'      => 'Nama harus berupa teks.',
                'nama.max'         => 'Nama tidak boleh lebih dari 255 karakter.',
                'nama.regex'       => 'Nama hanya boleh berisi huruf dan spasi.',

                'jk.required'      => 'Jenis kelamin wajib dipilih.',
                'jk.in'            => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',

                'email.required'   => 'Email wajib diisi.',
                'email.email'      => 'Format email tidak valid.',
                'email.unique'     => 'Email sudah terdaftar.',

                'telp.required'    => 'Nomor telepon wajib diisi.',
                'telp.numeric'     => 'Nomor telepon harus berupa angka.',
                'telp.digits_between' => 'Nomor telepon harus terdiri dari 10 sampai 15 digit.',

                'alamat.required'  => 'Alamat wajib diisi.',
                'alamat.string'    => 'Alamat harus berupa teks.',
                'alamat.min'       => 'Alamat minimal harus 10 karakter.',
                'alamat.max'       => 'Alamat tidak boleh lebih dari 500 karakter.',
            ]);

            $result = Lppm::ubahData($validated,$id_lppm);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Lppm berhasil diubah',
                'data'    => $result
            ], 201);

        } elseif ($request->isMethod('delete')) {

            $id = \Crypt::decryptString($id);
            $result = Lppm::hapusData($id);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Lppm berhasil dihapus',
                'data'    => $result
            ], 201);
        } else {
            return response()->json(['message' => 'Metode tidak didukung'], 405);
        }
    }
}
