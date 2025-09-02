<?php
namespace App\Http\Controllers;

use App\Models\Kegiatan; // asumsi model kegiatan dipakai untuk berita
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function show($id)
    {
        $berita = Kegiatan::findOrFail($id);
        return view('berita-detail', compact('berita'));
    }
}
