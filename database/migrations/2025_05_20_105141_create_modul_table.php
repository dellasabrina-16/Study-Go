<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulTable extends Migration
{
    public function up()
    {
        Schema::create('modul', function (Blueprint $table) {
            $table->id();
            $table->string('judul_modul', 255);
            $table->string('jurusan', 100);
            $table->string('level', 50);
            $table->text('deskripsi_modul')->nullable();
            $table->date('deadline')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('modul');
    }
}
