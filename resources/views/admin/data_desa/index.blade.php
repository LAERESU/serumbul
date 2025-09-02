@extends('admin.layout')

@section('title', 'Kelola Data Desa')
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

@section('content')
<div class="container">
    <h2>Daftar Data Desa</h2>
    <a href="{{ route('data_desa.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Data</th>
                <th>Tahun</th>
                <th>File</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->nama_data }}</td>
                <td>{{ $item->tahun_data }}</td>
                <td>
                    @if($item->url_data)
                        <div class="text-center">
                            <a href="{{ asset('files/' . $item->url_data) }}" target="_blank" class="btn btn-info btn-sm">
                            Lihat File
                            </a>
                        </div>
                    @else
                        Tidak ada file
                    @endif
                </td>
                <td>{{ $item->jumlah_data }}</td>
                <td>
                    <a href="{{ route('data_desa.edit', $item->id_data) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('data_desa.destroy', $item->id_data) }}" method="POST" style="display:inline-block;">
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
