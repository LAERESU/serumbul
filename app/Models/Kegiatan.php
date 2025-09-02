<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false; // kalau tabel tidak punya created_at & updated_at

    protected $fillable = [
        'nama_kegiatan',
        'url_gambar',
        'lokasi_kegiatan',
        'tanggal_kegiatan'
    ];
}
