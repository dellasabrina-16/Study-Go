<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi'; // sesuaikan nama tabel
    protected $fillable = [
        'modul_id',        // relasi ke modul
        'judul_materi',
        'url_video_youtube',
        'durasi_materi',
        'deskripsi_singkat',
    ];

    public function modul()
    {
        return $this->belongsTo(Modul::class, 'modul_id');
    }

}
