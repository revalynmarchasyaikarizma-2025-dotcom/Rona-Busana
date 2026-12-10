<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pakaian;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with('detailPemesanans.pakaian')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pemesanan.index', compact('pemesanans'));
    }

    public function create()
    {
        $pakaians = Pakaian::with('kategori')
            ->where('stok', '>', 0)
            ->orderBy('nama_pakaian')
            ->get();

        return view('pemesanan.create', compact('pakaians'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'catatan' => 'nullable|string|max:1000',
            'pakaian' => 'required|array|min:1',
            'pakaian.*.id' => 'required|exists:pakaians,id',
            'pakaian.*.jumlah' => 'required|integer|min:0',
        ]);

        $items = collect($validated['pakaian'])
            ->filter(fn ($item) => $item['jumlah'] > 0);

            // Pastikan semua pakaian berasal dari Vendor yang sama.
$vendorIds = Pakaian::whereIn(
    'id',
    $items->pluck('id')
)->pluck('vendor_id')->unique();

if ($vendorIds->count() > 1) {
    throw ValidationException::withMessages([
        'pakaian' => 'Dalam satu transaksi, kamu hanya boleh memilih pakaian dari satu Vendor.',
    ]);
}

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'pakaian' => 'Pilih minimal satu pakaian untuk disewa.',
            ]);
        }

        DB::transaction(function () use ($validated, $items) {
            $pemesanan = Pemesanan::create([
                'user_id' => Auth::id(),
                'tanggal_sewa' => $validated['tanggal_sewa'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($items as $item) {
                $pakaian = Pakaian::where('id', $item['id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pakaian->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'pakaian' => 'Stok ' . $pakaian->nama_pakaian . ' tidak mencukupi.',
                    ]);
                }

                DetailPemesanan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'pakaian_id' => $pakaian->id,
                    'jumlah' => $item['jumlah'],
                    'harga_sewa' => $pakaian->harga_sewa,
                ]);
            }
        });

        return redirect()
            ->route('pemesanan.index')
            ->with('success', 'Pengajuan penyewaan berhasil dikirim dan menunggu persetujuan Vendor.');
    }
}
