<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\RoleUser;
class Dosen extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'dm_dosen';
    protected $primaryKey = 'id_dsn';
    public $timestamps = true;

    protected $fillable = ['nidn', 'nama', 'email', 'telp', 'alamat', 'jk', 'status', 'id_usr','id_usr_ed'];
    protected $dates = ['deleted_at'];

    public static function tambahData(array $data) 
    {
        DB::beginTransaction();

        try {

            $user['name'] = $data['nama'];
            $user['email'] = $data['email'];
            $user['email_verified_at'] = Carbon::now();
            $user['password'] = bcrypt('Dosen@2025');
            $user['created_at'] = Carbon::now();
            $user = User::create($user);

            $id_usr = $user->id_usr;

            $role_usr['id_role'] = 5;
            $role_usr['id_usr'] = $id_usr;
            $role_usr['created_at'] = Carbon::now();
            $role_usr = RoleUser::create($role_usr);

            $data['created_at'] = Carbon::now();
            $data['status'] = 1;
            $data['id_usr'] = $id_usr;
            $data['id_usr_ed'] = \Auth::user()->id_usr;
            $dosen = self::create($data); 

            DB::commit();
            return $dosen;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan dosen: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }

    public static function ubahData(array $data,$id)
    {
        DB::beginTransaction();
        try {

            $dosen = self::findOrFail($id);

            $id_usr = $dosen['id_usr'];

            $user = User::findOrFail($id_usr);

            $user->update([
                'name' => $data['nama'],
                'email' => $data['email'],
                'updated_at' => Carbon::now(),
            ]);

            $dosen->update([
                'nidn'    => $data['nidn'],
                'nama'   => $data['nama'],
                'jk'     => $data['jk'],
                'email'  => $data['email'],
                'telp'   => $data['telp'],
                'alamat' => $data['alamat'],
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return $dosen;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal merubah dosen: ' . $e->getMessage());

            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public static function hapusData($id)
    {
        DB::beginTransaction();
        try {
            $dosen = self::findOrFail($id);
            
            $dosen->delete();

            $id_usr = $dosen['id_usr'];
            $user = User::findOrFail($id_usr);
            $user->delete();

            DB::commit();
            return $dosen;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal menghapus dosen: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }
    
}
