<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->increments('id_ajuan');
            $table->integer('id_dsn');
            $table->string('jns_pengajuan');
            $table->dateTime('tgl_pengajuan');
            $table->string('judul');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->integer('id_prodi');
            $table->date('tgl_verifikasi');
            $table->text('keterangan_verifikasi');
            $table->integer('id_lppm');
            $table->string('surat_tugas');
            $table->text('keterangan_lppm');
            $table->tinyInteger('status');
            $table->integer('id_usr_ed');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengajuan');
    }
};
