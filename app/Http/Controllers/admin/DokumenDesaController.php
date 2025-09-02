<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumenDesa;
use Illuminate\Http\Request;

class DokumenDesaController extends Controller
{
    public function index()
    {
        $data = DokumenDesa::all();
        return view('admin.data_desa.index', compact('data'));
    }

    public function create()
    {
        return view('admin.data_desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_data' => 'required',
            'tahun_data' => 'required|digits:4',
            'url_data' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
            'jumlah_data' => 'required|integer',
        ]);

        // Simpan file ke folder public/files
        $filename = null;
        if ($request->hasFile('url_data')) {
            $filename = time() . '_' . $request->file('url_data')->getClientOriginalName();
            $request->file('url_data')->move(public_path('files'), $filename);
        }

        DokumenDesa::create([
            'nama_data' => $request->nama_data,
            'tahun_data' => $request->tahun_data,
            'url_data' => $filename,
            'jumlah_data' => $request->jumlah_data,
        ]);

        return redirect()->route('data_desa.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dokumen = DokumenDesa::findOrFail($id);
        return view('admin.data_desa.edit', compact('dokumen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_data' => 'required',
            'tahun_data' => 'required|dates_format:Y',
            'url_data' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
            'jumlah_data' => 'required|integer',
        ]);

        $dokumen = DokumenDesa::findOrFail($id);

        if ($request->hasFile('url_data')) {
            $filename = time() . '_' . $request->file('url_data')->getClientOriginalName();
            $request->file('url_data')->move(public_path('files'), $filename);
            $dokumen->url_data = $filename;
        }

        $dokumen->nama_data = $request->nama_data;
        $dokumen->tahun_data = $request->tahun_data;
        $dokumen->jumlah_data = $request->jumlah_data;
        $dokumen->save();

        return redirect()->route('data_desa.index')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        $dokumen = DokumenDesa::findOrFail($id);
        $dokumen->delete();

        return redirect()->route('data_desa.index')->with('success', 'Data berhasil dihapus.');
    }
}   
