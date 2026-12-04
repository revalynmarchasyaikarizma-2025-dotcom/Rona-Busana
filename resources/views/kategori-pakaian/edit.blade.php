
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Rona Busana</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f8f4ee; color: #49372e; padding: 35px; }
        .container { max-width: 650px; margin: auto; }
        .card { background: white; padding: 28px; border-radius: 12px; }
        h1 { margin-bottom: 10px; }
        p { color: #88776d; margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input, textarea {
            width: 100%; padding: 12px; margin-bottom: 18px;
            border: 1px solid #ddd1c7; border-radius: 7px;
        }
        textarea { min-height: 110px; resize: vertical; }
        .btn {
            display: inline-block; padding: 11px 17px;
            border: none; border-radius: 7px;
            text-decoration: none; cursor: pointer;
        }
        .primary { background: #795548; color: white; }
        .secondary { background: #e8dfd5; color: #49372e; }
        .error { color: #b42318; font-size: 13px; margin-top: -12px; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Edit Kategori Pakaian</h1>
        <p>Perbarui informasi kategori pakaian.</p>

        <form action="{{ route('kategori-pakaian.update', $kategori_pakaian->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori"
                   value="{{ old('nama_kategori', $kategori_pakaian->nama_kategori) }}"
                   required>
            @error('nama_kategori')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi', $kategori_pakaian->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn primary">Simpan Perubahan</button>
            <a href="{{ route('kategori-pakaian.index') }}"
               class="btn secondary">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
