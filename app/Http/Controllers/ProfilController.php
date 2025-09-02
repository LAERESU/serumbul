<?php

namespace App\Http\Controllers;
use App\Models\DokumenDesa;
use App\Models\Kegiatan;
use App\Models\PejabatDesa;
use App\Models\Kelembagaan;

class ProfilController extends Controller
{
    public function index()
    {
        $data = DokumenDesa::all();
        $pejabat = PejabatDesa::all();
        $lembaga = Kelembagaan::all();
        $kegiatan = Kegiatan::all();

        return view('profil', compact(
            'pejabat',
            'lembaga',
            'data',
            'kegiatan'
        ));
    }

    public function welcome()
    {
        // misalnya hanya tampilkan kegiatan sebagai berita/galeri
        $berita = Kegiatan::orderBy('tanggal_kegiatan', 'desc')->take(6)->get();


        return view('welcome', compact('berita'));
    }

}
