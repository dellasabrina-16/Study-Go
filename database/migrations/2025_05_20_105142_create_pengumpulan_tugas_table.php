<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengumpulanTugasTable extends Migration
{
    public function up()
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('nis', 100);
            $table->string('jurusan', 100);
            $table->foreignId('modul_id')->constrained('modul')->cascadeOnDelete();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->text('jawaban')->nullable();
            $table->text('catatan')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->string('status', 100);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
}
