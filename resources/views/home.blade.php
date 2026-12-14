<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekstrakurikuler Sekolah</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: #f8fafc;
            color: #334155;
        }

        nav {
            background: #172554;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
        }

        nav h2 { margin: 0; font-size: 23px; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-size: 14px;
            font-weight: bold;
        }

        nav a:hover { color: #93c5fd; }

        .hero {
            background: linear-gradient(135deg, #172554, #2563eb);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 { font-size: 42px; margin-bottom: 18px; }

        .hero p {
            max-width: 650px;
            margin: auto;
            font-size: 17px;
            line-height: 1.8;
            color: #dbeafe;
        }

        .hero-button {
            display: inline-block;
            margin-top: 30px;
            padding: 14px 25px;
            background: white;
            color: #1e40af;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .informasi {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 35px 8%;
        }

        .info-card {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .info-card h3 { color: #1e40af; }

        .container { padding: 55px 8%; }

        .judul {
            text-align: center;
            margin-bottom: 30px;
        }

        .judul h2 {
            color: #172554;
            font-size: 30px;
        }

        .judul p { color: #64748b; }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
        }

        .search-form button {
            padding: 14px 24px;
            background: #1e40af;
            color: white;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-form button:hover { background: #172554; }

        .reset-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #1e40af;
            text-decoration: none;
        }

        .kegiatan-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .kegiatan-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
            transition: .3s;
        }

        .kegiatan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
        }

        .kegiatan-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .no-foto {
            height: 200px;
            background: #dbeafe;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #1e40af;
        }

        .isi { padding: 22px; }

        .isi h3 {
            color: #1e40af;
            font-size: 21px;
            margin-top: 0;
        }

        .isi p {
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
        }

        .kosong {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        .tentang {
            background: #dbeafe;
            padding: 55px 8%;
            text-align: center;
        }

        .tentang h2 { color: #172554; }

        .tentang p {
            max-width: 750px;
            margin: auto;
            line-height: 1.8;
        }

        footer {
            background: #172554;
            color: white;
            text-align: center;
            padding: 25px;
        }

        footer p { margin: 5px; font-size: 14px; }

        @media (max-width: 700px) {
            nav { flex-direction: column; gap: 18px; }
            nav a { margin: 0 7px; }
            .hero h1 { font-size: 30px; }
            .informasi { grid-template-columns: 1fr; }
        }

        @media (max-width: 450px) {
            .search-form { flex-direction: column; }
        }
    </style>
</head>

<body>

<nav>
    <h2>EKSTRAKURIKULER</h2>

    <div>
        <a href="/">Beranda</a>
        <a href="#kegiatan">Kegiatan</a>
        <a href="#tentang">Tentang</a>
        <a href="{{ route('admin.login') }}">Admin</a>
    </div>
</nav>

<section class="hero">
    <h1>Kembangkan Bakat dan Prestasimu!</h1>

    <p>
        Temukan kegiatan yang sesuai dengan minat dan bakatmu.
        Kembangkan potensi, kreativitas, dan kemampuan bersama teman-teman.
    </p>

    <a href="#kegiatan" class="hero-button">Lihat Kegiatan</a>
</section>

<section class="informasi">
    <div class="info-card">
        <h3>Pengembangan Bakat</h3>
        <p>Temukan dan kembangkan kemampuan terbaikmu.</p>
    </div>

    <div class="info-card">
        <h3>Kerja Sama</h3>
        <p>Belajar bekerja sama dan membangun kekompakan.</p>
    </div>

    <div class="info-card">
        <h3>Prestasi Siswa</h3>
        <p>Asah kemampuan untuk meraih prestasi.</p>
    </div>
</section>

<section class="container" id="kegiatan">
    <div class="judul">
        <h2>Daftar Kegiatan Ekstrakurikuler</h2>
        <p>Cari dan temukan kegiatan yang kamu minati.</p>
    </div>

    <form action="{{ route('home') }}" method="GET" class="search-form">
        <input
            type="text"
            name="cari"
            value="{{ request('cari') }}"
            placeholder="Cari nama kegiatan ekstrakurikuler..."
        >

        <button type="submit">Cari</button>
    </form>

    @if(request('cari'))
        <a href="{{ route('home') }}" class="reset-link">Tampilkan semua kegiatan</a>
    @endif

    <div class="kegiatan-list">
        @forelse($kegiatans as $kegiatan)
            <div class="kegiatan-card">

                @if($kegiatan->foto)
                    <img
                        src="{{ asset('storage/'.$kegiatan->foto) }}"
                        alt="{{ $kegiatan->nama_kegiatan }}"
                    >
                @else
                    <div class="no-foto">Foto belum tersedia</div>
                @endif

                <div class="isi">
                    <h3>{{ $kegiatan->nama_kegiatan }}</h3>
                    <p><strong>Pembina:</strong> {{ $kegiatan->pembina }}</p>
                    <p><strong>Hari:</strong> {{ $kegiatan->hari }}</p>
                    <p><strong>Jam:</strong> {{ $kegiatan->jam }}</p>
                    <p><strong>Lokasi:</strong> {{ $kegiatan->lokasi }}</p>
                    <p>{{ $kegiatan->deskripsi }}</p>
                </div>

            </div>
        @empty
            <div class="kosong">
                <h3>
                    {{ request('cari') ? 'Kegiatan Tidak Ditemukan' : 'Belum Ada Kegiatan' }}
                </h3>
                <p>
                    {{ request('cari') ? 'Coba gunakan kata kunci lainnya.' : 'Informasi kegiatan belum tersedia.' }}
                </p>
            </div>
        @endforelse
    </div>
</section>

<section class="tentang" id="tentang">
    <h2>Tentang Ekstrakurikuler</h2>
    <p>
        Kegiatan ekstrakurikuler merupakan kegiatan di luar jam pelajaran
        yang bertujuan mengembangkan minat, bakat, kreativitas,
        kedisiplinan, dan kemampuan sosial siswa.
    </p>
</section>

<footer>
    <p>&copy; {{ date('Y') }} Ekstrakurikuler Sekolah</p>
    <p>Semua Hak Dilindungi.</p>
</footer>

</body>
</html>