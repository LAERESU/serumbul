    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Profil Desa</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        @vite(['resources/css/styleprofile.css', 'resources/js/script.js'])
    </head>
    <body>
        <div id="app">
            <div class="header">
                <div class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Desa Seruni Mumbul">
                    <h1>Desa Seruni Mumbul</h1>
                </div>
                <div class="menu">
                    <ul>
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="#profil">Profil</a></li>
                        <li><a href="#kelembagaan">Kelembagaan</a></li>
                        <li><a href="#datadesa">Data Desa</a></li>
                        <li><a href="#galeri">Galeri</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </div>
            </div>
            <div class="profil-section" id="profil">
                <h2>Profil Desa Seruni Mumbul</h2>
                <p>Desa Seruni Mumbul adalah sebuah desa yang terletak di Kecamatan X, Kabupaten Y. Desa ini memiliki potensi alam yang melimpah dan masyarakat yang ramah.</p>
                <div class="profil-card scrollable">
                    @foreach ($pejabat as $pjb)
                    <div class="profil-item">
                        <img src="{{ asset( $pjb->url_gambar) }}" alt="{{ $pjb->nama_jabatan }}">
                        <h3>{{ $pjb->nama_jabatan }}</h3>
                        <h3>{{ $pjb->nama_pejabat }}</h3>
                    </div>
                    @endforeach
                </div>
                <div class="sejarah">
                    <h3>Sejarah Singkat Desa</h3>
                    <p>Desa Seruni Mumbul didirikan pada tahun 2011 dan sejak itu telah berkembang pesat dalam berbagai aspek, termasuk infrastruktur, pendidikan, dan kesehatan.</p>
                </div>
                <div class="potensi">
                    <h3>Potensi Desa</h3>
                    <p>Desa Seruni Mumbul memiliki potensi alam yang melimpah, termasuk pertanian, perikanan, dan pariwisata. Wisata Denda Seruni adalah salah satu destinasi wisata unggulan yang menarik banyak pengunjung.</p>
                </div>
                <div class="visi-misi">
                    <h3>Visi dan Misi Desa</h3>
                    <p><strong>Visi:</strong> Mewujudkan Desa Seruni Mumbul yang mandiri, sejahtera, dan berbudaya.</p>
                    <p><strong>Misi:</strong></p>
                    <ul>
                        <li>Meningkatkan kualitas pendidikan dan kesehatan masyarakat.</li>
                        <li>Mengembangkan potensi ekonomi lokal melalui pemberdayaan masyarakat.</li>
                        <li>Memelihara lingkungan hidup yang bersih dan sehat.</li>
                    </ul>
                </div>
            </div>
            <div class="kelembagaan-section" id="kelembagaan">
                <h2>Kelembagaan Desa</h2>
                <p>Desa Seruni Mumbul memiliki berbagai lembaga yang berperan dalam pembangunan desa, seperti BPD, PKK, dan Karang Taruna.</p>
                <div class="kelembagaan-list">
                    @foreach ($lembaga as $lbg) 
                        <div class="kelembagaan-item">
                            <h3>{{ $lbg->nama_lembaga }}</h3>
                            <p>Ketua: {{ $lbg->ketua_lembaga }}</p>
                            <p>Sekretaris: {{ $lbg->sekretaris_lembaga }}</p>
                            <p>Bendahara: {{ $lbg->bendahara_lembaga }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="data-desa-section" id="datadesa">
                <h2>Data Desa</h2>
                <div class="box-data scrollable">
                    @if ($data->isEmpty())
                        <p>Tidak ada data desa yang tersedia.</p>
                    @else
                        @foreach ($data as $d)
                            <div class="data-item">
                                <h3>{{ $d->nama_data }}</h3>
                                <a href="{{ asset($d->url_data) }}" download>Download {{ $d->nama_data }}</a>
                                <p>Tahun {{ $d->tahun_data }}</p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="galeri-section" id="galeri">
                <h2>Galeri Desa</h2>
                <div class="activity-card scrollable">
                    @if ($kegiatan->isEmpty())
                        <p>Tidak ada kegiatan desa yang tersedia.</p>
                    @else
                        @foreach ($kegiatan as $kegiatanItem)
                            <a href="{{ route('berita.show', $kegiatanItem->id_kegiatan) }}" class="activity-item">
                                <img src="{{ asset($kegiatanItem->url_gambar) }}" alt="{{ $kegiatanItem->nama_kegiatan }}">
                                <p><b>{{ $kegiatanItem->nama_kegiatan }}</b></p>
                                <p>{{ $kegiatanItem->lokasi_kegiatan }}, {{ \Carbon\Carbon::parse($kegiatanItem->tanggal_kegiatan)->format('d M Y') }}</p>
                                <p>{{ Str::limit($kegiatanItem->deskripsi, 100) }}</p>
                            </a>
                        @endforeach
                    @endif
                </div>

            </div>
            <div class="kontak-section" id="kontak">
                <h2>Kontak Kami</h2>
                <p>Untuk informasi lebih lanjut, silakan hubungi kami melalui:</p>
                <ul>
                    <li>Email: <a href="mailto:desaserunimumbul@gmail.com">desaserunimumbul@gmail.com</a></li>
                    <li>Telepon: <a href="tel:+62123456789">+62 123 456 789</a></li>
                </ul>
            </div>
        </div>
        <footer>
            <p>&copy; {{ date('Y') }} Pemerintah Desa Seruni Mumbul.</p>
        </footer>
    </body>
    </html>