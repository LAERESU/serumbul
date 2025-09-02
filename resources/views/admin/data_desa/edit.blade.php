@extends('admin.layout')
@section('title', 'Edit Data Desa')

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

@section('content')
<div class="container">
    <h2>Edit Data Desa</h2>
    <form action="{{ route('data_desa.update', $dokumen->id_data) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Data</label>
            <input type="text" name="nama_data" class="form-control" value="{{ $dokumen->nama_data }}" required>
        </div>

        <div class="mb-3">
            <label>Tahun Data</label>
            <input type="number" name="tahun_data" class="form-control" value="{{ $dokumen->tahun_data }}" required>
        </div>

        <div class="mb-3">
            <label>File Data</label>
            <input type="file" name="url_data" class="form-control">
            @if($dokumen->url_data)
                <small class="text-muted">File saat ini: {{ $dokumen->url_data }}</small>
            @endif
        </div>

        <div class="mb-3">
            <label>Jumlah Data</label>
            <input type="number" name="jumlah_data" class="form-control" value="{{ $dokumen->jumlah_data }}" required>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('data_desa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
