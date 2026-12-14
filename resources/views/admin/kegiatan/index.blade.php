<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kegiatan Ekstrakurikuler</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f4f6;
        }

        .container {
            padding: 30px;
            margin-left: 240px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1e3a8a;
            color: white;
        }

        .aksi a {
            color: #1e3a8a;
            margin-right: 8px;
        }

        .aksi button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 7px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>Data Kegiatan Ekstrakurikuler</h2>
        <p>Kelola seluruh kegiatan ekstrakurikuler sekolah.</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.kegiatan.create') }}" class="btn">
        + Tambah Kegiatan
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Pembina</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Lokasi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($kegiatans as $kegiatan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kegiatan->nama_kegiatan }}</td>
                    <td>{{ $kegiatan->pembina }}</td>
                    <td>{{ $kegiatan->hari }}</td>
                    <td>{{ $kegiatan->jam }}</td>
                    <td>{{ $kegiatan->lokasi }}</td>
                    <td>
                        @if($kegiatan->foto)
                            <img src="{{ asset('storage/'.$kegiatan->foto) }}"
                                 width="70" alt="Foto kegiatan">
                        @else
                            Belum ada foto
                        @endif
                    </td>
                    <td class="aksi">
                        <a href="{{ route('admin.kegiatan.edit', $kegiatan->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('admin.kegiatan.destroy', $kegiatan->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada data kegiatan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

</div>

</body>
</html>