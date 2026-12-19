<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prodi extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'dm_prodi';
    protected $primaryKey = 'id_prodi';
    public $timestamps = true;

    protected $fillable = ['nidn', 'nama', 'email', 'telp', 'alamat', 'jk', 'status', 'id_usr','id_usr_ed'];
    protected $dates = ['deleted_at'];

    public static function tambahData(array $data) 
    {
        DB::beginTransaction();

        try {
            $data['created_at'] = Carbon::now();
            $data['status'] = 1;
            $data['id_usr'] = 0;
            $data['id_usr_ed'] = \Auth::user()->id_usr;
            $prodi = self::create($data); 

            DB::commit();
            return $prodi;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan prodi: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }

    public static function ubahData(array $data,$id)
    {
        DB::beginTransaction();
        try {

            $prodi = self::findOrFail($id);

            $prodi->update([
                'nidn'    => $data['nidn'],
                'nama'   => $data['nama'],
                'jk'     => $data['jk'],
                'email'  => $data['email'],
                'telp'   => $data['telp'],
                'alamat' => $data['alamat'],
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return $prodi;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal merubah prodi: ' . $e->getMessage());

            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public static function hapusData($id)
    {
        DB::beginTransaction();
        try {
            $prodi = self::findOrFail($id);
            
            $prodi->delete(); // Soft delete langsung

            DB::commit();
            return $prodi;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal menghapus prodi: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }
}
