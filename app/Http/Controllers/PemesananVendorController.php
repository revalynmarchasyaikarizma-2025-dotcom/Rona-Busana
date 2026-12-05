<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pakaian;
use App\Models\SerahTerima;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemesananVendorController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with([
            'user',
            'detailPemesanans.pakaian',
        ])->latest()->paginate(10);

        return view('pemesanan-vendor.index', compact('pemesanans'));
    }

    public function setujui(Pemesanan $pemesanan)
    {
        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        $pemesanan->update([
            'status' => 'disetujui',
            'diproses_oleh' => Auth::id(),
            'diproses_pada' => now(),
        ]);

        return back()->with('success', 'Pesanan berhasil disetujui.');
    }

    public function tolak(Pemesanan $pemesanan)
    {
        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        $pemesanan->update([
            'status' => 'ditolak',
            'diproses_oleh' => Auth::id(),
            'diproses_pada' => now(),
        ]);

        return back()->with('success', 'Pesanan berhasil ditolak.');
    }

    // T3: Serah Terima Pakaian
    public function serahTerima(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($pemesanan, $validated) {
            $pesanan = Pemesanan::with('detailPemesanans')
                ->lockForUpdate()
                ->findOrFail($pemesanan->id);

            if ($pesanan->status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan harus berstatus Disetujui sebelum diserahkan.',
                ]);
            }

            if (SerahTerima::where('pemesanan_id', $pesanan->id)->exists()) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Serah terima untuk pesanan ini sudah tercatat.',
                ]);
            }

            foreach ($pesanan->detailPemesanans as $detail) {
                $pakaian = Pakaian::where('id', $detail->pakaian_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pakaian->stok < $detail->jumlah) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok ' . $pakaian->nama_pakaian . ' tidak mencukupi.',
                    ]);
                }

                $pakaian->decrement('stok', $detail->jumlah);
            }

            SerahTerima::create([
                'pemesanan_id' => $pesanan->id,
                'vendor_id' => Auth::id(),
                'tanggal_serah_terima' => now(),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $pesanan->update([
                'status' => 'diserahkan',
            ]);
        });

        return back()->with('success', 'Serah terima berhasil dicatat. Stok pakaian telah diperbarui.');
    }

    // T4: Pengembalian Pakaian
    public function pengembalian(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'kondisi_pakaian' => 'required|string|max:100',
            'denda' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($pemesanan, $validated) {
            $pesanan = Pemesanan::with('detailPemesanans')
                ->lockForUpdate()
                ->findOrFail($pemesanan->id);

            if ($pesanan->status !== 'diserahkan') {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pakaian harus berstatus Diserahkan sebelum dikembalikan.',
                ]);
            }

            if (!SerahTerima::where('pemesanan_id', $pesanan->id)->exists()) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Catatan serah terima belum ditemukan.',
                ]);
            }

            if (Pengembalian::where('pemesanan_id', $pesanan->id)->exists()) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pengembalian untuk pesanan ini sudah tercatat.',
                ]);
            }

            foreach ($pesanan->detailPemesanans as $detail) {
                $pakaian = Pakaian::where('id', $detail->pakaian_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pakaian->increment('stok', $detail->jumlah);
            }

            Pengembalian::create([
                'pemesanan_id' => $pesanan->id,
                'vendor_id' => Auth::id(),
                'tanggal_pengembalian' => now(),
                'kondisi_pakaian' => $validated['kondisi_pakaian'],
                'denda' => $validated['denda'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $pesanan->update([
                'status' => 'dikembalikan',
            ]);
        });

        return back()->with('success', 'Pengembalian berhasil dicatat. Stok pakaian telah dikembalikan.');
    }
}
