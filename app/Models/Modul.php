<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    protected $table = 'modul';
    protected $fillable = [
        'judul_modul',
        'jurusan',
        'level',
        'deskripsi_modul',
        'deadline',
        'gambar',
    ];

    public function materi()
    {
        return $this->hasMany(Materi::class, 'modul_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'modul_id');
    }

    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

}



