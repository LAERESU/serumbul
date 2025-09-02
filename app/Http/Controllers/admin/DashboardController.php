<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\DokumenDesa;
use App\Models\Kelembagaan;
use App\Models\Lembaga;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKegiatan = Kegiatan::count();
        $totalDokumen = DokumenDesa::count();
        $totalLembaga = Kelembagaan::count();

        return view('admin.dashboard', compact('totalKegiatan', 'totalDokumen', 'totalLembaga'));
    }
}
