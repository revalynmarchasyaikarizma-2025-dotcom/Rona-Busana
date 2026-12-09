@extends('layouts.app')

@section('title', 'Review - Rona Busana')

@section('content')
<div style="max-width:1000px;margin:auto;">
    <h1 style="color:#795548;">Ulasan Penyewaan Saya</h1>

    <p style="color:#777;">
        Berikan penilaian dan ulasan setelah pakaian adat selesai dikembalikan.
    </p>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:6px;margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:6px;margin-bottom:15px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:6px;margin-bottom:15px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="{{ route('dashboard') }}"
       style="display:inline-block;margin-bottom:20px;color:#795548;">
        Kembali ke Dashboard
    </a>

    @forelse($pemesanans as $pemesanan)
        <div style="background:white;padding:20px;margin-bottom:20px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.08);">

            <h3 style="color:#795548;">
                Pemesanan #{{ $pemesanan->id }}
            </h3>

            <p>
                <strong>Tanggal Sewa:</strong>
                {{ $pemesanan->tanggal_sewa }}
            </p>

            <p>
                <strong>Tanggal Kembali:</strong>
                {{ $pemesanan->tanggal_kembali }}
            </p>

            <p>
                <strong>Status:</strong> Sudah Dikembalikan
            </p>

            <h4>Daftar Pakaian</h4>

            <ul>
                @foreach($pemesanan->detailPemesanans as $detail)
                    <li>
                        {{ $detail->pakaian->nama_pakaian ?? 'Pakaian' }}
                    </li>
                @endforeach
            </ul>

            @if(isset($reviews[$pemesanan->id]))
                <hr>

                <h4>Ulasan Kamu</h4>

                <p style="color:#e0a800;font-size:22px;">
                    {{ str_repeat('★', $reviews[$pemesanan->id]->rating) }}{{ str_repeat('☆', 5 - $reviews[$pemesanan->id]->rating) }}
                </p>

                <p>
                    {{ $reviews[$pemesanan->id]->komentar ?? 'Tidak ada komentar.' }}
                </p>

                <small style="color:green;">Ulasan sudah dikirim.</small>

            @else
                <hr>

                <h4>Berikan Penilaian</h4>

                <form action="{{ route('review.store', $pemesanan->id) }}" method="POST">
                    @csrf

                    <label><strong>Rating (1–5 bintang)</strong></label>

                    <div style="margin:10px 0;">
                        @for($i = 5; $i >= 1; $i--)
                            <label style="margin-right:12px;">
                                <input type="radio" name="rating" value="{{ $i }}" required>
                                {{ $i }} ★
                            </label>
                        @endfor
                    </div>

                    <label for="komentar">
                        <strong>Komentar</strong>
                    </label>

                    <textarea
                        name="komentar"
                        id="komentar"
                        rows="4"
                        maxlength="2000"
                        placeholder="Ceritakan pengalaman penyewaan kamu..."
                        style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;margin-top:8px;"
                    >{{ old('komentar') }}</textarea>

                    <button type="submit"
                            style="background:#795548;color:white;padding:10px 20px;border:0;border-radius:6px;cursor:pointer;margin-top:12px;">
                        Kirim Ulasan
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div style="background:white;padding:25px;border-radius:10px;text-align:center;">
            <h3>Belum Ada Pesanan yang Bisa Diulas</h3>
            <p>Ulasan dapat diberikan setelah pakaian selesai dikembalikan.</p>
        </div>
    @endforelse
</div>
@endsection
