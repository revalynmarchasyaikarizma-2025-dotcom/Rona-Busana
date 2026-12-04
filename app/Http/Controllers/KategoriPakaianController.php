<?php

namespace App\Http\Controllers;

use App\Models\KategoriPakaian;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriPakaianController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $kategoris = KategoriPakaian::when($keyword, function ($query) use ($keyword) {
            return $query->where('nama_kategori', 'like', '%' . $keyword . '%');
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('kategori-pakaian.index', compact('kategoris', 'keyword'));
    }

    public function create()
    {
        return view('kategori-pakaian.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_pakaians,nama_kategori',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        KategoriPakaian::create($validated);

        return redirect()->route('kategori-pakaian.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriPakaian $kategori_pakaian)
    {
        return view('kategori-pakaian.edit', compact('kategori_pakaian'));
    }

    public function update(Request $request, KategoriPakaian $kategori_pakaian)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_pakaians', 'nama_kategori')
                    ->ignore($kategori_pakaian->id),
            ],
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $kategori_pakaian->update($validated);

        return redirect()->route('kategori-pakaian.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriPakaian $kategori_pakaian)
    {
        $kategori_pakaian->delete();

        return redirect()->route('kategori-pakaian.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
