
@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1100px; margin: 30px auto; padding: 0 15px;">

    <h1 style="color: #654321;">Pesanan Masuk</h1>
    <p>Kelola pengajuan penyewaan, serah terima, dan pengembalian pakaian.</p>

    @if (session('success'))
        <div style="background:#d4edda; color:#155724; padding:12px; margin:15px 0; border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="background:#f8d7da; color:#721c24; padding:12px; margin:15px 0; border-radius:6px;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:12px; margin:15px 0; border-radius:6px;">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse ($pemesanans as $pesanan)
        <div style="border:1px solid #ddd; border-radius:8px; padding:20px; margin:20px 0; background:#fff;">

            <h3>Pesanan #{{ $pesanan->id }}</h3>

            <p><strong>Nama penyewa:</strong> {{ $pesanan->user->name ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $pesanan->user->email ?? '-' }}</p>
            <p><strong>Tanggal sewa:</strong> {{ $pesanan->tanggal_sewa->format('d-m-Y') }}</p>
            <p><strong>Tanggal kembali:</strong> {{ $pesanan->tanggal_kembali->format('d-m-Y') }}</p>

            <p>
                <strong>Status:</strong>
                <span style="font-weight:bold;">
                    {{ ucfirst($pesanan->status) }}
                </span>
            </p>

            <h4>Daftar Pakaian</h4>
            <ul>
                @foreach ($pesanan->detailPemesanans as $detail)
                    <li>
                        {{ $detail->pakaian->nama_pakaian ?? 'Pakaian tidak tersedia' }}
                        — {{ $detail->jumlah }} buah
                        — Rp{{ number_format($detail->harga_sewa, 0, ',', '.') }}
                    </li>
                @endforeach
            </ul>

            <hr style="margin:20px 0;">

            {{-- T2: Persetujuan Pesanan --}}
            @if ($pesanan->status === 'menunggu')
                <h4>Persetujuan Pesanan (T2)</h4>

                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <form action="{{ route('pemesanan.setujui', $pesanan->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            style="background:#287a46; color:white; padding:10px 16px; border:0; border-radius:5px; cursor:pointer;">
                            Setujui
                        </button>
                    </form>

                    <form action="{{ route('pemesanan.tolak', $pesanan->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            onclick="return confirm('Yakin ingin menolak pesanan ini?')"
                            style="background:#b83232; color:white; padding:10px 16px; border:0; border-radius:5px; cursor:pointer;">
                            Tolak
                        </button>
                    </form>
                </div>

            {{-- T3: Serah Terima --}}
            @elseif ($pesanan->status === 'disetujui')
                <h4>Serah Terima Pakaian (T3)</h4>

                <form action="{{ route('pemesanan.serah-terima', $pesanan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <label>Catatan Serah Terima</label>
                    <textarea name="catatan" rows="2"
                        style="display:block; width:100%; padding:10px; margin:8px 0 12px; box-sizing:border-box;"
                        placeholder="Catatan tambahan (opsional)"></textarea>

                    <button type="submit"
                        onclick="return confirm('Yakin pakaian sudah diserahkan kepada penyewa?')"
                        style="background:#8a623d; color:white; padding:10px 16px; border:0; border-radius:5px; cursor:pointer;">
                        Catat Serah Terima
                    </button>
                </form>

            {{-- T4: Pengembalian --}}
            @elseif ($pesanan->status === 'diserahkan')
                <h4>Pengembalian Pakaian (T4)</h4>

                <form action="{{ route('pemesanan.pengembalian', $pesanan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <label>Kondisi Pakaian</label>
                    <select name="kondisi_pakaian" required
                        style="display:block; width:100%; padding:10px; margin:8px 0 12px;">
                        <option value="">-- Pilih kondisi --</option>
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>

                    <label>Denda (Rp)</label>
                    <input type="number" name="denda" min="0" value="0" required
                        style="display:block; width:100%; padding:10px; margin:8px 0 12px; box-sizing:border-box;">

                    <label>Catatan Pengembalian</label>
                    <textarea name="catatan" rows="2"
                        style="display:block; width:100%; padding:10px; margin:8px 0 12px; box-sizing:border-box;"
                        placeholder="Catatan tambahan (opsional)"></textarea>

                    <button type="submit"
                        onclick="return confirm('Yakin pakaian sudah diterima kembali?')"
                        style="background:#287a46; color:white; padding:10px 16px; border:0; border-radius:5px; cursor:pointer;">
                        Catat Pengembalian
                    </button>
                </form>

            @elseif ($pesanan->status === 'dikembalikan')
                <p style="color:#287a46;"><strong>Pesanan selesai dikembalikan.</strong></p>

            @elseif ($pesanan->status === 'ditolak')
                <p style="color:#b83232;"><strong>Pesanan ditolak.</strong></p>
            @endif

        </div>
    @empty
        <p>Belum ada pesanan masuk.</p>
    @endforelse

    <div style="margin-top:20px;">
        {{ $pemesanans->links() }}
    </div>

</div>
@endsection
