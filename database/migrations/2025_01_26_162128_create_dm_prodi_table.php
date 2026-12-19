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
        Schema::create('dm_prodi', function (Blueprint $table) {
            $table->increments('id_prodi');
            $table->string('nidn');
            $table->string('nama');
            $table->string('jk');
            $table->string('email');
            $table->string('telp');
            $table->text('alamat');
            $table->tinyInteger('status');
            $table->integer('id_usr');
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
        Schema::dropIfExists('dm_prodi');
    }
};
