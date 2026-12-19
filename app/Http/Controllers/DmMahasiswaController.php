<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\Mahasiswa;
use DB;
class DmMahasiswaController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pageDmMahasiswa()
    {
        return view('pages.backend.admin.dm_mahasiswa');
    }

    public function dataDmMahasiswa(Request $request, $id = null)
    {
        try {
           if ($id !== null) {
                $id_mhs = Crypt::decryptString($id);

                $mahasiswa = DB::table('dm_mahasiswa')
                    ->whereNull('deleted_at')
                    ->where('id_mhs', $id_mhs)
                    ->get();
            } else {
                $mahasiswa = DB::table('dm_mahasiswa')
                    ->whereNull('deleted_at')
                    ->get();
            }

            $data = $mahasiswa->map(function ($mhs) {
                return [
                    'id_mhs' => Crypt::encryptString($mhs->id_mhs),
                    'npm' => $mhs->npm,
                    'nama' => $mhs->nama,
                    'jk' => $mhs->jk,
                    'email' => $mhs->email,
                    'telp' => $mhs->telp,
                    'alamat' => $mhs->alamat,
                    'status' => $mhs->status,
                ];
            });

            return response()->json(['data' => $data, 'id_mhs' => $id]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['message' => 'ID tidak valid'], 400);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Terjadi kesalahan', 'error' => $th->getMessage()], 500);
        }
    }

    public function tableDmMahasiswa(Request $request)
    {
        $dm_mhs = \DB::select("SELECT id_mhs,npm,nama,jk,email,telp,alamat,status
                                FROM dm_mahasiswa
                                WHERE deleted_at is null");
        return Datatables::of($dm_mhs)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                $id_mhs = \Crypt::encryptString($row->id_mhs);
                $btn = '<div class="btn-group">
                          <button type="button" class="btn btn-primary btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-cog"></i>
                          </button>
                          <ul class="dropdown-menu dropdown-menu-end" style="">
                            <li><a class="dropdown-item modalDetail" href="javascript:void(0);" data-id="'.$id_mhs.'"><i class="bx bx-detail"></i> Detail Mahasiswa</a></li>
                            <li><a class="dropdown-item modalUbah" href="javascript:void(0);" data-id="'.$id_mhs.'"><i class="bx bx-edit"></i> Ubah Mahasiswa</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" data-id="'.$id_mhs.'" id="hapusData"><i class="bx bx-trash"></i> Hapus Mahasiswa</a></li>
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

    public function crudDmMahasiswa(Request $request, $id = null)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'npm'    => 'required|numeric|digits_between:8,12|unique:dm_mahasiswa,npm',
                'nama'   => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'jk'     => 'required|in:L,P',
                'email'  => 'required|email|unique:dm_mahasiswa,email',
                'telp'   => 'required|numeric|digits_between:10,15',
                'alamat' => 'required|string|min:10|max:500',
            ], [
                'npm.required'     => 'NPM wajib diisi.',
                'npm.numeric'      => 'NPM harus berupa angka.',
                'npm.digits_between' => 'NPM harus terdiri dari 8 sampai 12 digit.',
                'npm.unique'       => 'NPM sudah terdaftar.',
            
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
    
            $result = Mahasiswa::tambahData($validated);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Mahasiswa berhasil ditambahkan',
                'data'    => $result
            ], 201);

        } elseif ($request->isMethod('put')) {
            $id_mhs = \Crypt::decryptString($id); 
            // Validasi input
            $validated = $request->validate([
                'npm'    => "required|numeric|digits_between:8,12|unique:dm_mahasiswa,npm,$id_mhs,id_mhs",
                'nama'   => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'jk'     => 'required|in:L,P',
                'email'  => "required|email|unique:dm_mahasiswa,email,$id_mhs,id_mhs",
                'telp'   => 'required|numeric|digits_between:10,15',
                'alamat' => 'required|string|min:10|max:500',
            ], [
                'npm.required'     => 'NPM wajib diisi.',
                'npm.numeric'      => 'NPM harus berupa angka.',
                'npm.digits_between' => 'NPM harus terdiri dari 8 sampai 12 digit.',
                'npm.unique'       => 'NPM sudah terdaftar.',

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

            $result = Mahasiswa::ubahData($validated,$id_mhs);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Mahasiswa berhasil diubah',
                'data'    => $result
            ], 201);

        } elseif ($request->isMethod('delete')) {

            $id = \Crypt::decryptString($id);
            $result = Mahasiswa::hapusData($id);

            if (isset($result['error'])) {
                return response()->json(['message' => 'Error: ' . $result['error']], 500);
            }

            return response()->json([
                'message' => 'Mahasiswa berhasil dihapus',
                'data'    => $result
            ], 201);
        } else {
            return response()->json(['message' => 'Metode tidak didukung'], 405);
        }
    }
}
