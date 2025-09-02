@extends('admin.layout')
@section('title', 'Tambah Data Desa')

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

@section('content')
<div class="container">
    <h2>Tambah Data Desa</h2>
    <form action="{{ route('data_desa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Data</label>
            <input type="text" name="nama_data" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tahun Data</label>
            <input type="number" name="tahun_data" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Upload Dokumen / File</label>
            <input type="file" name="url_data" class="form-control">
        </div>
        <div class="mb-3">
            <label>Jumlah Data</label>
            <input type="number" name="jumlah_data" class="form-control" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('data_desa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
