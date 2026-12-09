<?php
namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Menampilkan pesanan yang sudah dikembalikan
    public function index()
    {
        $pemesanans = Pemesanan::with([
            'detailPemesanans.pakaian'
        ])
            ->where('user_id', Auth::id())
            ->where('status', 'dikembalikan')
            ->latest()
            ->get();

        $reviews = Review::where('user_id', Auth::id())
            ->get()
            ->keyBy('pemesanan_id');

        return view('review.index', compact(
            'pemesanans',
            'reviews'
        ));
    }

    // Menyimpan ulasan pengguna
    public function store(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:2000',
        ]);

        // Pastikan pesanan milik pengguna yang login
        if ($pemesanan->user_id !== Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses ke pesanan ini.');
        }

        // Pastikan pakaian sudah dikembalikan
        if ($pemesanan->status !== 'dikembalikan') {
            return back()->with(
                'error',
                'Ulasan hanya dapat diberikan setelah pakaian dikembalikan.'
            );
        }

        // Pastikan belum pernah memberikan ulasan
        $sudahReview = Review::where(
            'pemesanan_id',
            $pemesanan->id
        )->exists();

        if ($sudahReview) {
            return back()->with(
                'error',
                'Pesanan ini sudah memiliki ulasan.'
            );
        }

        Review::create([
            'pemesanan_id' => $pemesanan->id,
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return redirect()
            ->route('review.index')
            ->with('success', 'Terima kasih! Ulasan berhasil dikirim.');
    }
}
