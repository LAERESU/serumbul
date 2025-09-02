@extends('admin.layout')

@section('title', 'Kelola Kegiatan')
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

@section('content')
<div class="container">
    <h2>Daftar Kegiatan</h2>
    <a href="{{ route('kegiatan.create') }}" class="btn btn-primary mb-3">Tambah Kegiatan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Kegiatan</th>
                <th>Gambar</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kegiatan as $item)
            <tr>
                <td>{{ $item->nama_kegiatan }}</td>
                <td>
                    @if($item->url_gambar)
                        <div class="text-center">
                            <img src="{{ asset($item->url_gambar) }}" alt="Gambar Kegiatan" style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                    @else
                        Tidak ada gambar
                    @endif
                </td>
                <td>{{ $item->lokasi_kegiatan }}</td>
                <td>{{ $item->tanggal_kegiatan }}</td>
                <td>
                    <a href="{{ route('kegiatan.edit', $item->id_kegiatan) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('kegiatan.destroy', $item->id_kegiatan) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
