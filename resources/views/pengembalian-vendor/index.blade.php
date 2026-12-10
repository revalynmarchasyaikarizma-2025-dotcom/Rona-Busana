@extends('layouts.app')

@section('title', 'Pengembalian - Rona Busana')

@section('content')
<div style="max-width:1100px;margin:auto;padding:20px;">

    <h1 style="color:#654321;">Daftar Pengembalian</h1>

    <p>Kelola pengembalian pakaian dari pelanggan.</p>

    <a href="{{ route('pemesanan-vendor.index') }}"
       style="display:inline-block;margin-bottom:20px;color:#654321;">
        &larr; Kembali ke Pesanan Masuk
    </a>

    @if(session('success'))
        <div style="padding:12px;background:#d4edda;color:#155724;margin-bottom:15px;border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:12px;background:#f8d7da;color:#721c24;margin-bottom:15px;border-radius:6px;">
            {{ session('error') }}
        </div>
    @endif

    @forelse($pemesanans as $pemesanan)

        <div style="border:1px solid #ddd;border-radius:10px;padding:20px;margin-bottom:20px;background:#fff;">

            <h3>Pesanan #{{ $pemesanan->id }}</h3>

            <p><strong>Nama Pelanggan:</strong>
                {{ $pemesanan->user->name ?? '-' }}
            </p>

            <p><strong>Tanggal Sewa:</strong>
                {{ $pemesanan->tanggal_sewa->format('d-m-Y') }}
            </p>

            <p><strong>Tanggal Kembali:</strong>
                {{ $pemesanan->tanggal_kembali->format('d-m-Y') }}
            </p>

            <p><strong>Status:</strong>
                {{ ucfirst($pemesanan->status) }}
            </p>

            <hr>

            <strong>Daftar Pakaian:</strong>

            <ul>
                @foreach($pemesanan->detailPemesanans as $detail)
                    <li>
                        {{ $detail->pakaian->nama_pakaian ?? 'Pakaian tidak tersedia' }}
                        — Jumlah: {{ $detail->jumlah }}
                    </li>
                @endforeach
            </ul>

            @if($pemesanan->status === 'diserahkan')

                <hr>

                <h4>Catat Pengembalian</h4>

                <form action="{{ route('pemesanan.pengembalian', $pemesanan->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div style="margin-bottom:12px;">
                        <label>Kondisi Pakaian</label>
                        <input type="text"
                               name="kondisi_pakaian"
                               required
                               maxlength="100"
                               placeholder="Contoh: Baik, rusak ringan"
                               style="display:block;width:100%;padding:10px;margin-top:5px;">
                    </div>

                    <div style="margin-bottom:12px;">
                        <label>Denda (Rp)</label>
                        <input type="number"
                               name="denda"
                               min="0"
                               step="0.01"
                               value="0"
                               required
                               style="display:block;width:100%;padding:10px;margin-top:5px;">
                    </div>

                    <div style="margin-bottom:12px;">
                        <label>Catatan</label>
                        <textarea name="catatan"
                                  maxlength="1000"
                                  style="display:block;width:100%;padding:10px;margin-top:5px;"
                                  placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>

                    <button type="submit"
                            onclick="return confirm('Apakah pengembalian pakaian ini sudah benar?')"
                            style="background:#654321;color:white;padding:10px 18px;border:none;border-radius:5px;cursor:pointer;">
                        Catat Pengembalian
                    </button>

                </form>

            @elseif($pemesanan->status === 'dikembalikan')

                <hr>

                <h4 style="color:green;">Pengembalian Selesai</h4>

                <p><strong>Tanggal Pengembalian:</strong>
                    {{ $pemesanan->pengembalian?->tanggal_pengembalian?->format('d-m-Y H:i') ?? '-' }}
                </p>

                <p><strong>Kondisi Pakaian:</strong>
                    {{ $pemesanan->pengembalian->kondisi_pakaian ?? '-' }}
                </p>

                <p><strong>Denda:</strong>
                    Rp {{ number_format((float) ($pemesanan->pengembalian->denda ?? 0), 0, ',', '.') }}
                </p>

                <p><strong>Catatan:</strong>
                    {{ $pemesanan->pengembalian->catatan ?? '-' }}
                </p>

            @endif

        </div>

    @empty

        <div style="padding:25px;text-align:center;background:#f5f5f5;border-radius:8px;">
            Belum ada data pengembalian pakaian.
        </div>

    @endforelse

    <div style="margin-top:20px;">
        {{ $pemesanans->links() }}
    </div>

</div>
@endsection
