<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Desa Seruni Mumbul</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/style.css', 'resources/js/script.js'])

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<body>
<div id="app">

    <!-- Slider Fullscreen -->
    <div class="swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('images/bg-desa.jpg') }}" alt="Slide 1">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/card.jpeg') }}" alt="Slide 2">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/logo.jpg') }}" alt="Slide 3">
            </div>
        </div>

        <!-- Tombol Profil -->
        <a href="{{ url('/profil') }}" class="profile-btn">Profil</a>

        <!-- Navigasi Swiper -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- Berita/Galeri -->
    <section class="berita-section">
        <h2>Berita & Galeri Desa</h2>
        @foreach ($berita as $item)
        <a href="{{ route('berita.show', $item->id_kegiatan) }}" class="berita-item">
            <img src="{{ asset($item->url_gambar) }}" alt="{{ $item->nama_kegiatan }}">
            <div class="berita-content">
                <h3>{{ $item->nama_kegiatan }}</h3>
                <span class="lokasi">{{ $item->lokasi_kegiatan }},</span>
                <span class="tahun">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</span>
                <p>{{ Str::limit($item->deskripsi, 120) }}</p>
            </div>
        </a>
        @endforeach
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} Pemerintah Desa Seruni Mumbul.</p>
    </footer>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.swiper', {
        loop: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
</script>
</body>
</html>
