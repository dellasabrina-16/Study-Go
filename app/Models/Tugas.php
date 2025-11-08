<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas'; // sesuaikan nama tabel
    protected $fillable = [
        'modul_id',        // relasi ke modul
        'judul_tugas',
        'deskripsi_tugas',
    ];

    public function modul()
    {
        return $this->belongsTo(Modul::class, 'modul_id');
    }
}
