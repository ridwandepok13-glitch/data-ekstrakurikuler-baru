<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kegiatan Ekstrakurikuler</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #1e3a8a;
            color: white;
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN KEGIATAN EKSTRAKURIKULER</h2>
    <p>Data Kegiatan Ekstrakurikuler Sekolah</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Pembina</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Lokasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($kegiatans as $index => $kegiatan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kegiatan->nama_kegiatan }}</td>
                    <td>{{ $kegiatan->pembina }}</td>
                    <td>{{ $kegiatan->hari }}</td>
                    <td>{{ $kegiatan->jam }}</td>
                    <td>{{ $kegiatan->lokasi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data kegiatan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y') }}
    </div>

</body>
</html>