<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PejabatDesa extends Model
{
    protected $table = 'pejabat_desa';
    protected $fillable = ['id_pejabat', 'nama_jabatan', 'nama_pejabat', 'url_gambar'];
}
