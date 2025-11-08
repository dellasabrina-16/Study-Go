<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    public function modul()
    {
        return $this->belongsTo(Modul::class, 'modul_id');
    }
    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    protected $fillable = [
        'nis',
        'nama',
        'jurusan',
        'modul_id',
        'tugas_id',
        'jawaban',
        'nilai',
        'status',
        'catatan'
    ];

    use HasFactory;
}
