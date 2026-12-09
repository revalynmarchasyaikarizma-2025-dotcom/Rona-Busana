
@extends('layouts.app')

@section('title', 'Data Penyewaan - Rona Busana')

@section('content')
<div style="max-width:1200px;margin:auto;">

    <h1 style="color:#654321;">Data Penyewaan</h1>
    <p>Daftar seluruh transaksi penyewaan pakaian Rona Busana.</p>

    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>

    @if(session('success'))
        <div style="background:#d4edda;padding:12px;margin:15px 0;">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('superadmin.penyewaan.index') }}"
          style="background:white;padding:15px;margin:20px 0;border-radius:8px;">

        <input type="text" name="cari"
               value="{{ request('cari') }}"
               placeholder="Cari nama atau email pengguna..."
               style="padding:10px;width:250px;">

        <select name="status" style="padding:10px;">
            <option value="">Semua Status</option>
            @foreach(['menunggu', 'disetujui', 'ditolak', 'diserahkan', 'dikembalikan'] as $status)
                <option value="{{ $status }}"
                    {{ request('status') === $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('superadmin.penyewaan.index') }}">Reset</a>
    </form>

    <div style="overflow-x:auto;background:white;padding:15px;border-radius:8px;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#654321;color:white;">
                    <th style="padding:12px;">ID</th>
                    <th style="padding:12px;">Penyewa</th>
                    <th style="padding:12px;">Tanggal Sewa</th>
                    <th style="padding:12px;">Tanggal Kembali</th>
                    <th style="padding:12px;">Detail Pakaian</th>
                    <th style="padding:12px;">Total</th>
                    <th style="padding:12px;">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pemesanans as $pemesanan)
                    <tr style="border-bottom:1px solid #ddd;">
                        <td style="padding:12px;">{{ $pemesanan->id }}</td>

                        <td style="padding:12px;">
                            {{ $pemesanan->user?->name ?? 'Pengguna tidak tersedia' }}
                            <br>
                            <small>{{ $pemesanan->user?->email ?? '-' }}</small>
                        </td>

                        <td style="padding:12px;">
                            {{ $pemesanan->tanggal_sewa?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td style="padding:12px;">
                            {{ $pemesanan->tanggal_kembali?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td style="padding:12px;">
                            @forelse($pemesanan->detailPemesanans as $detail)
                                {{ $detail->pakaian?->nama_pakaian ?? 'Pakaian tidak tersedia' }}
                                <br>
                                <small>
                                    Jumlah: {{ $detail->jumlah }}
                                    | Harga: Rp{{ number_format((float) $detail->harga_sewa, 0, ',', '.') }}
                                </small>
                                <br>
                            @empty
                                Tidak ada detail pakaian.
                            @endforelse
                        </td>

                        <td style="padding:12px;">
                            Rp{{ number_format(
                                $pemesanan->detailPemesanans->sum(
                                    fn($detail) => $detail->jumlah * $detail->harga_sewa
                                ), 0, ',', '.'
                            ) }}
                        </td>

                        <td style="padding:12px;">
                            {{ ucfirst($pemesanan->status) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:20px;text-align:center;">
                            Belum ada data penyewaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $pemesanans->links() }}
    </div>

</div>
@endsection
