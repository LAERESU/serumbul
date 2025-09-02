<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::all();
        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'lokasi_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
        ]);

        $namaFile = null;

        // Kalau ada file gambar
        if ($request->hasFile('gambar')) {
            // Buat nama unik supaya tidak bentrok
            $namaFile = time() . '_' . $request->file('gambar')->getClientOriginalName();
            // Simpan ke folder public/images
            $request->file('gambar')->move(public_path('images'), $namaFile);
        }

        // Simpan ke database
        \App\Models\Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'url_gambar' => $namaFile ? 'images/' . $namaFile : null,
            'lokasi_kegiatan' => $request->lokasi_kegiatan,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
        ]);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }


    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'url_gambar' => 'nullable|string|max:255',
            'lokasi_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
        ]);

        $kegiatan->update($request->all());

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
