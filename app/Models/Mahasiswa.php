<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
class Mahasiswa extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'dm_mahasiswa';
    protected $primaryKey = 'id_mhs';
    public $timestamps = true;

    protected $fillable = ['npm', 'nama', 'email', 'telp', 'alamat', 'jk', 'status', 'id_usr_ed'];
    protected $dates = ['deleted_at'];

    public static function tambahData(array $data) 
    {
        DB::beginTransaction();

        try {
            $data['created_at'] = Carbon::now();
            $data['status'] = 1;
            $data['id_usr_ed'] = \Auth::user()->id_usr;
            $mahasiswa = self::create($data); 

            DB::commit();
            return $mahasiswa;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan mahasiswa: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }

    public static function ubahData(array $data,$id)
    {
        DB::beginTransaction();
        try {

            $mahasiswa = self::findOrFail($id);

            $mahasiswa->update([
                'npm'    => $data['npm'],
                'nama'   => $data['nama'],
                'jk'     => $data['jk'],
                'email'  => $data['email'],
                'telp'   => $data['telp'],
                'alamat' => $data['alamat'],
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return $mahasiswa;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal merubah mahasiswa: ' . $e->getMessage());

            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public static function hapusData($id)
    {
        DB::beginTransaction();
        try {
            $mahasiswa = self::findOrFail($id);
            
            $mahasiswa->delete();

            DB::commit();
            return $mahasiswa;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal menghapus mahasiswa: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }
    
}
