<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenDesa extends Model
{
    protected $table = 'data_desa';
    protected $primaryKey = 'id_data';
    public $incrementing = true;
    protected $fillable = ['nama_data', 'tahun_data', 'url_data', 'jumlah_data'];
    public $timestamps = false; // jika tabel tidak memiliki created_at & updated_at
}
