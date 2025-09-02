<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Desa Seruni Mumbul</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/styleprofile.css', 'resources/css/berita.css', 'resources/js/script.js'])
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Desa">
            <h1>Desa Seruni Mumbul</h1>
        </div>
        <div class="menu">
            <ul>
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ url('/profil ') }}">Profil</a></li>
                <li><a href="{{ url('/profil/#kelembagaan') }}">Kelembagaan</a></li>
                <li><a href="{{ url('/profil/#datadesa') }}">Data Desa</a></li>
                <li><a href="{{ url('/profil/#galeri') }}">Galeri</a></li>
                <li><a href="{{ url('/profil/#kontak') }}">Kontak</a></li>
            </ul>
        </div>
    </div>

    <div class="berita-detail">
        <h2 class="judul-berita">{{ $berita->nama_kegiatan }}</h2>
        <p class="meta-berita">
            {{ \Carbon\Carbon::parse($berita->tanggal_kegiatan)->format('d M Y') }} |
            Lokasi: {{ $berita->lokasi_kegiatan }}
        </p>
        <div class="gambar-berita">
            <img src="{{ asset($berita->url_gambar) }}" alt="{{ $berita->nama_kegiatan }}">
        </div>
        <div class="isi-berita">
            {!! nl2br(e($berita->deskripsi)) !!}
        </div>


        <div class="back-link">
            <a href="{{ url()->previous() }}">Kembali</a>
        </div>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Pemerintah Desa Seruni Mumbul.</p>
    </footer>
</body>
</html>
