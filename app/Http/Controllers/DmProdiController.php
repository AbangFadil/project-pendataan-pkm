<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\Prodi;
class DmProdiController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageDmProdi()
    {
        return view('pages.backend.admin.dm_prodi');
    }

    public function tableDmProdi(Request $request)
    {
        $dm_prodi = \DB::select("SELECT id_prodi,nidn,nama,jk,email,telp,alamat,status
                                FROM dm_prodi
                                WHERE deleted_at is null");
        return Datatables::of($dm_prodi)
        ->addIndexColumn()
        ->addColumn('aksi', function ($row) {
            $id_prodi = \Crypt::encryptString($row->id_prodi);
            $btn = '<div class="btn-group">
                    <button type="button" class="btn btn-primary btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-cog"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="">
                        <li><a class="dropdown-item modalDetail" href="javascript:void(0);" data-id="'.$id_prodi.'"><i class="bx bx-detail"></i> Detail Prodi</a></li>
                        <li><a class="dropdown-item modalUbah" href="javascript:void(0);" data-id="'.$id_prodi.'"><i class="bx bx-edit"></i> Ubah Prodi</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);" data-id="'.$id_prodi.'" id="hapusData"><i class="bx bx-trash"></i> Hapus Prodi</a></li>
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

    public function dataDmProdi(Request $request,$id = null)
    {
        try {
            $id_prodi = \Crypt::decryptString($id);

            $data = \DB::select("SELECT * FROM dm_prodi WHERE deleted_at is null AND id_prodi=$id_prodi ")[0];

            return response()->json(['data'=>$data,'id_prodi'=>$id]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function crudDmProdi(Request $request, $id = null)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'nidn'    => 'required|numeric|digits_between:8,12|unique:dm_prodi,nidn',
                'nama'   => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'jk'     => 'required|in:L,P',
                'email'  => 'required|email|unique:dm_prodi,email',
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
    
            $result = Prodi::tambahData($validated);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Prodi berhasil ditambahkan',
                'data'    => $result
            ], 201);

        } elseif ($request->isMethod('put')) {
            $id_prodi = \Crypt::decryptString($id); 
            // Validasi input
            $validated = $request->validate([
                'nidn'    => "required|numeric|digits_between:8,12|unique:dm_prodi,nidn,$id_prodi,id_prodi",
                'nama'   => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'jk'     => 'required|in:L,P',
                'email'  => "required|email|unique:dm_prodi,email,$id_prodi,id_prodi",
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

            $result = Prodi::ubahData($validated,$id_prodi);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Prodi berhasil diubah',
                'data'    => $result
            ], 201);

        } elseif ($request->isMethod('delete')) {

            $id = \Crypt::decryptString($id);
            $result = Prodi::hapusData($id);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Prodi berhasil dihapus',
                'data'    => $result
            ], 201);
        } else {
            return response()->json(['message' => 'Metode tidak didukung'], 405);
        }
    }
}
