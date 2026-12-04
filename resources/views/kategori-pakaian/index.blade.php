
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Pakaian - Rona Busana</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8f4ee;
            color: #49372e;
            padding: 35px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #88776d;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        input {
            padding: 11px 14px;
            border: 1px solid #ddd1c7;
            border-radius: 7px;
            width: 260px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #795548;
            color: white;
        }

        .btn-edit {
            background: #e8dfd5;
            color: #49372e;
        }

        .btn-delete {
            background: #f7dddd;
            color: #a52a2a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #eee6df;
            text-align: left;
        }

        th {
            background: #f5eee7;
        }

        .alert {
            background: #e2f3e5;
            color: #286738;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 650px) {
            body {
                padding: 15px;
            }

            .card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Data Kategori Pakaian</h1>
        <p>Kelola kategori pakaian pada Rona Busana.</p>
    </div>

    <div class="card">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="top-bar">
            <form action="{{ route('kategori-pakaian.index') }}" method="GET">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari kategori pakaian..."
                    value="{{ $keyword ?? '' }}"
                >
                <button type="submit" class="btn btn-edit">Cari</button>
            </form>

            <a href="{{ route('kategori-pakaian.create') }}"
               class="btn btn-primary">
                + Tambah Kategori
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $loop->index }}</td>
                        <td>{{ $kategori->nama_kategori }}</td>
                        <td>{{ $kategori->deskripsi ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('kategori-pakaian.edit', $kategori->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('kategori-pakaian.destroy', $kategori->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Belum ada data kategori pakaian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $kategoris->links() }}
        </div>

    </div>
</div>
</body>
</html>
