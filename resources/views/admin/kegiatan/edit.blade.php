@extends('admin.layout')

@section('content')
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<div class="container">
    <h2>Edit Kegiatan</h2>
    <form action="{{ route('kegiatan.update', $kegiatan->id_kegiatan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Kegiatan</label>
            <input type="text" name="nama_kegiatan" class="form-control" value="{{ $kegiatan->nama_kegiatan }}" required>
        </div>
        <div class="mb-3">
            <label>URL Gambar</label>
            <input type="text" name="url_gambar" class="form-control" value="{{ $kegiatan->url_gambar }}">
        </div>
        <div class="mb-3">
            <label>Lokasi Kegiatan</label>
            <input type="text" name="lokasi_kegiatan" class="form-control" value="{{ $kegiatan->lokasi_kegiatan }}" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Kegiatan</label>
            <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ $kegiatan->tanggal_kegiatan }}" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
