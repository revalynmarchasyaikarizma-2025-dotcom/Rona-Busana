<?php

namespace App\Http\Controllers;

use App\Models\Pakaian;
use App\Models\KategoriPakaian;
use Illuminate\Http\Request;

class PakaianController extends Controller
{
    // Memeriksa apakah Vendor memiliki pakaian tersebut
    private function periksaPemilik(Pakaian $pakaian): void
    {
        $user = auth()->user();

        if (
            $user->role->nama_role === 'Vendor' &&
            $pakaian->vendor_id !== $user->id
        ) {
            abort(403, 'Kamu tidak memiliki akses ke pakaian ini.');
        }
    }

    // Menampilkan daftar pakaian
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $query = Pakaian::with('kategori');

        // Vendor hanya melihat pakaian miliknya
        if (auth()->user()->role->nama_role === 'Vendor') {
            $query->where('vendor_id', auth()->id());
        }

        $pakaians = $query
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama_pakaian', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pakaian.index', compact('pakaians', 'keyword'));
    }

    // Menampilkan formulir tambah pakaian
    public function create()
    {
        $kategoris = KategoriPakaian::orderBy('nama_kategori')->get();

        return view('pakaian.create', compact('kategoris'));
    }

    // Menyimpan pakaian baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_pakaian_id' => 'required|exists:kategori_pakaians,id',
            'nama_pakaian' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'ukuran' => 'nullable|string|max:50',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        // Vendor otomatis menjadi pemilik pakaian
        if (auth()->user()->role->nama_role === 'Vendor') {
            $validated['vendor_id'] = auth()->id();
        }

        Pakaian::create($validated);

        return redirect()->route('pakaian.index')
            ->with('success', 'Pakaian berhasil ditambahkan.');
    }

    // Menampilkan formulir edit pakaian
    public function edit(Pakaian $pakaian)
    {
        $this->periksaPemilik($pakaian);

        $kategoris = KategoriPakaian::orderBy('nama_kategori')->get();

        return view('pakaian.edit', compact('pakaian', 'kategoris'));
    }

    // Memperbarui data pakaian
    public function update(Request $request, Pakaian $pakaian)
    {
        $this->periksaPemilik($pakaian);

        $validated = $request->validate([
            'kategori_pakaian_id' => 'required|exists:kategori_pakaians,id',
            'nama_pakaian' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'ukuran' => 'nullable|string|max:50',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $pakaian->update($validated);

        return redirect()->route('pakaian.index')
            ->with('success', 'Pakaian berhasil diperbarui.');
    }

    // Menghapus pakaian
    public function destroy(Pakaian $pakaian)
    {
        $this->periksaPemilik($pakaian);

        $pakaian->delete();

        return redirect()->route('pakaian.index')
            ->with('success', 'Pakaian berhasil dihapus.');
    }
}
