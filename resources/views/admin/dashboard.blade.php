<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f4f6;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #1e3a8a;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #2c4fa3;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .header, .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .jumlah {
            background: #dbeafe;
            padding: 20px;
            border-radius: 10px;
            max-width: 250px;
        }

        .jumlah h2 {
            color: #1e3a8a;
            font-size: 35px;
            margin: 10px 0;
        }

        button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        .tombol-pdf {
            display: inline-block;
            background: #1e3a8a;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('home') }}">Halaman Utama</a>
        <a href="{{ route('admin.kegiatan.index') }}">Data Kegiatan</a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="content">

        <div class="header">
            <h2>Dashboard Admin</h2>
            <p>Selamat datang, {{ session('admin_nama') }}!</p>
        </div>

        <div class="card">
            <h3>Ringkasan Data</h3>

            <div class="jumlah">
                <p>Total Kegiatan Ekstrakurikuler</p>
                <h2>{{ $totalKegiatan }}</h2>
                <p>Jumlah kegiatan terdaftar</p>
            </div>
        </div>

        <div class="card">
            <h3>Data Kegiatan Ekstrakurikuler</h3>
            <p>Selamat datang di halaman pengelolaan data kegiatan ekstrakurikuler.</p>

            <a href="{{ route('admin.laporan.kegiatan') }}" class="tombol-pdf">
                Cetak Laporan PDF
            </a>
        </div>

    </div>

</body>
</html>