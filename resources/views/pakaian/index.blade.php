@extends('layouts.app')

@section('title', 'Data Pakaian - Rona Busana')

@section('content')
<div style="max-width:1100px; margin:auto;">
    <h1 style="color:#654321;">Data Pakaian</h1>
    <p>Kelola daftar pakaian yang tersedia di Rona Busana.</p>

    @if(session('success'))
        <div style="background:#d4edda; padding:12px; margin:15px 0; border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('pakaian.create') }}"
       style="display:inline-block; background:#795548; color:white; padding:10px 16px; border-radius:6px; text-decoration:none; margin:10px 0;">
        + Tambah Pakaian
    </a>

    <form action="{{ route('pakaian.index') }}" method="GET" style="margin:15px 0;">
        <input type="text" name="keyword" value="{{ $keyword }}"
               placeholder="Cari nama pakaian..."
               style="padding:10px; width:250px; border:1px solid #ccc; border-radius:5px;">
        <button type="submit" style="padding:10px 16px; background:#795548; color:white; border:0; border-radius:5px;">
            Cari
        </button>
        <a href="{{ route('pakaian.index') }}">Reset</a>
    </form>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; background:white;">
            <thead style="background:#795548; color:white;">
                <tr>
                    <th style="padding:12px;">No.</th>
                    <th>Nama Pakaian</th>
                    <th>Kategori</th>
                    <th>Ukuran</th>
                    <th>Harga Sewa</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pakaians as $pakaian)
                    <tr style="border-bottom:1px solid #ddd; text-align:center;">
                        <td style="padding:12px;">{{ $loop->iteration + ($pakaians->currentPage() - 1) * $pakaians->perPage() }}</td>
                        <td>{{ $pakaian->nama_pakaian }}</td>
                        <td>{{ $pakaian->kategori?->nama_kategori ?? '-' }}</td>
                        <td>{{ $pakaian->ukuran ?? '-' }}</td>
                        <td>Rp{{ number_format($pakaian->harga_sewa, 0, ',', '.') }}</td>
                        <td>{{ $pakaian->stok }}</td>
                        <td>
                            <a href="{{ route('pakaian.edit', $pakaian->id) }}">Edit</a>

                            <form action="{{ route('pakaian.destroy', $pakaian->id) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus pakaian ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color:red; border:0; background:none; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:20px; text-align:center;">
                            Belum ada data pakaian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $pakaians->links() }}
    </div>
</div>
@endsection
