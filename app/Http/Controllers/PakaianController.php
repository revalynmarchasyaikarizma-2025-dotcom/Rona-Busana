<?php

namespace App\Http\Controllers;

use App\Models\Pakaian;
use App\Models\KategoriPakaian;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PakaianController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pakaians = Pakaian::with('kategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama_pakaian', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pakaian.index', compact('pakaians', 'keyword'));
    }

    public function create()
    {
        $kategoris = KategoriPakaian::orderBy('nama_kategori')->get();

        return view('pakaian.create', compact('kategoris'));
    }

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

        Pakaian::create($validated);

        return redirect()->route('pakaian.index')
            ->with('success', 'Pakaian berhasil ditambahkan.');
    }

    public function edit(Pakaian $pakaian)
    {
        $kategoris = KategoriPakaian::orderBy('nama_kategori')->get();

        return view('pakaian.edit', compact('pakaian', 'kategoris'));
    }

    public function update(Request $request, Pakaian $pakaian)
    {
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

    public function destroy(Pakaian $pakaian)
    {
        $pakaian->delete();

        return redirect()->route('pakaian.index')
            ->with('success', 'Pakaian berhasil dihapus.');
    }
}
