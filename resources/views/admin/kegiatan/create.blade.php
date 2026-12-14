<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f3f4f6;
        }

        .container {
            max-width: 700px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }

        h2 {
            color: #1e3a8a;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        textarea {
            height: 110px;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #1e3a8a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .kembali {
            color: #1e3a8a;
            text-decoration: none;
            margin-left: 10px;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Kegiatan Ekstrakurikuler</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kegiatan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Nama Kegiatan</label>
        <input type="text" name="nama_kegiatan"
               value="{{ old('nama_kegiatan') }}" required>

        <label>Nama Pembina</label>
        <input type="text" name="pembina"
               value="{{ old('pembina') }}" required>

        <label>Hari</label>
        <input type="text" name="hari"
               value="{{ old('hari') }}" placeholder="Contoh: Senin" required>

        <label>Jam</label>
        <input type="text" name="jam"
               value="{{ old('jam') }}" placeholder="Contoh: 15.00 - 17.00" required>

        <label>Lokasi</label>
        <input type="text" name="lokasi"
               value="{{ old('lokasi') }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>

        <label>Foto Kegiatan</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit">Simpan Kegiatan</button>

        <a href="{{ route('admin.kegiatan.index') }}" class="kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>