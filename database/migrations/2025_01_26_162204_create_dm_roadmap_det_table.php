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
        Schema::create('dm_roadmap_det', function (Blueprint $table) {
            $table->increments('id_rmd');
            $table->integer('id_rm');
            $table->string('judul');
            $table->string('sub_judul');
            $table->text('deskripsi');
            $table->integer('flow');
            $table->integer('parent');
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
        Schema::dropIfExists('dm_roadmap_det');
    }
};
