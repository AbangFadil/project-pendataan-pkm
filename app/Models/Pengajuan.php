<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Dosen;

class Pengajuan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'pengajuan';
    protected $primaryKey = 'id_ajuan';
    public $timestamps = true;

    protected $fillable = ['id_dsn', 'jns_pengajuan', 'tgl_pengajuan', 'judul', 'tgl_mulai', 'tgl_selesai', 
                            'id_prodi', 'tgl_verifikasi','keterangan_verifikasi', 'id_lppm', 'surat_tugas', 
                            'keterangan_lppm', 'status', 'id_usr_ed'];

    protected $dates = ['deleted_at'];

    public static function ajuanData($data)
    {
        DB::beginTransaction();

        try {

            $id_usr = \Auth::user()->id_usr;

            $id_dsn = Dosen::where('id_usr', $id_usr)->value('id_dsn');

            if (!$id_dsn) {
                return response()->json(['message' => 'Data dosen tidak ditemukan'], 404);
            }

            $data['id_dsn'] = $id_dsn;
            $data['jns_pengajuan'] = 'Penelitian';
            $data['tgl_pengajuan'] = Carbon::now();
            $data['status'] = 100;
            $data['id_usr_ed'] = $id_usr;
            $pengajuan = self::create($data); 

            DB::commit();
            return $pengajuan;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal melakukan Pengajuan Penelitian : ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }
}
