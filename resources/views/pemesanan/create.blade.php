@extends('layouts.app')

@section('title', 'Ajukan Penyewaan - Rona Busana')

@section('content')
<div style="max-width:800px;margin:auto;">
    <h1 style="color:#654321;">Form Pengajuan Penyewaan</h1>
    <p>Pilih pakaian adat yang ingin kamu sewa.</p>

    @if($errors->any())
        <div style="background:#f8d7da;padding:12px;border-radius:6px;margin-bottom:15px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="POST">
        @csrf

        <label>Tanggal Sewa</label>
        <input type="date" name="tanggal_sewa"
               value="{{ old('tanggal_sewa') }}" required
               min="{{ date('Y-m-d') }}"
               style="display:block;width:100%;padding:10px;margin:8px 0 15px;">

        <label>Tanggal Pengembalian</label>
        <input type="date" name="tanggal_kembali"
               value="{{ old('tanggal_kembali') }}" required
               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
               style="display:block;width:100%;padding:10px;margin:8px 0 15px;">

        <h3>Pilih Pakaian</h3>

        @forelse($pakaians as $pakaian)
            <div style="border:1px solid #ddd;padding:15px;margin-bottom:10px;border-radius:6px;">
                <strong>{{ $pakaian->nama_pakaian }}</strong><br>
                Kategori: {{ $pakaian->kategori?->nama_kategori ?? '-' }}<br>
                Ukuran: {{ $pakaian->ukuran ?? '-' }}<br>
                Harga sewa: Rp{{ number_format($pakaian->harga_sewa,0,',','.') }}<br>
                Stok tersedia: {{ $pakaian->stok }}

                <input type="hidden"
                       name="pakaian[{{ $loop->index }}][id]"
                       value="{{ $pakaian->id }}">

                <label style="display:block;margin-top:10px;">Jumlah sewa</label>
                <input type="number"
                       name="pakaian[{{ $loop->index }}][jumlah]"
                       min="0"
                       max="{{ $pakaian->stok }}"
                       value="{{ old('pakaian.'.$loop->index.'.jumlah', 0) }}"
                       style="padding:8px;width:100px;">
            </div>
        @empty
            <p>Belum ada pakaian yang tersedia.</p>
        @endforelse

        <label>Catatan tambahan</label>
        <textarea name="catatan" rows="3"
                  style="display:block;width:100%;padding:10px;margin:8px 0 20px;">{{ old('catatan') }}</textarea>

        <button type="submit"
                style="background:#795548;color:white;padding:12px 20px;border:0;border-radius:5px;">
            Ajukan Penyewaan
        </button>

        <a href="{{ route('pemesanan.index') }}" style="margin-left:10px;">Kembali</a>
    </form>
</div>
@endsection
