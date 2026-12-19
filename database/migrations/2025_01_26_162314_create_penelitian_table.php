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
        Schema::create('penelitian', function (Blueprint $table) {
            $table->increments('id_pl');
            $table->integer('id_ajuan');
            $table->string('judul');
            $table->string('penulis');
            $table->string('tahun_terbit');
            $table->string('sitasi');
            $table->text('deskripsi');
            $table->string('halaman');
            $table->string('volume');
            $table->string('issue');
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
        Schema::dropIfExists('penelitian');
    }
};
