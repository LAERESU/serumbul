<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kelembagaan extends Model
{
    protected $table = 'kelembagaan';
    protected $fillable = ['id_lembaga', 'nama_lembaga', 'ketua_lembaga', 'sekretaris_lembaga', 'bendahara_lembaga'];
}
