@extends('layouts.app')

@section('title', 'Daftar Pemesanan - Rona Busana')

@section('content')
<div style="max-width:1000px;margin:auto;">
    <h1 style="color:#654321;">Daftar Penyewaan Saya</h1>

    @if(session('success'))
        <div style="background:#d4edda;padding:12px;border-radius:6px;margin:15px 0;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('pemesanan.create') }}"
       style="display:inline-block;background:#795548;color:white;padding:10px 16px;border-radius:5px;text-decoration:none;margin:10px 0 20px;">
        + Ajukan Penyewaan
    </a>

    @forelse($pemesanans as $pemesanan)
        <div style="border:1px solid #ddd;border-radius:8px;padding:20px;margin-bottom:15px;">
            <h3>Pemesanan #{{ $pemesanan->id }}</h3>

            <p>Tanggal sewa: {{ $pemesanan->tanggal_sewa->format('d-m-Y') }}</p>
            <p>Tanggal kembali: {{ $pemesanan->tanggal_kembali->format('d-m-Y') }}</p>
            <p>Status:
                <strong>{{ ucfirst($pemesanan->status) }}</strong>
            </p>

            <h4>Daftar Pakaian</h4>

            <ul>
                @foreach($pemesanan->detailPemesanans as $detail)
                    <li>
                        {{ $detail->pakaian->nama_pakaian }}
                        — {{ $detail->jumlah }} buah
                        — Rp{{ number_format($detail->harga_sewa,0,',','.') }}
                    </li>
                @endforeach
            </ul>

            @if($pemesanan->catatan)
                <p>Catatan: {{ $pemesanan->catatan }}</p>
            @endif
        </div>
    @empty
        <p>Belum ada pengajuan penyewaan.</p>
    @endforelse

    {{ $pemesanans->links() }}
</div>
@endsection
