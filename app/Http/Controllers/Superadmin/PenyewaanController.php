<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with([
            'user',
            'detailPemesanans.pakaian',
        ])->latest();

        // Filter berdasarkan status penyewaan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan nama atau email pengguna
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('user', function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        $pemesanans = $query->paginate(10)->withQueryString();

        return view('superadmin.penyewaan.index', compact('pemesanans'));
    }
}
