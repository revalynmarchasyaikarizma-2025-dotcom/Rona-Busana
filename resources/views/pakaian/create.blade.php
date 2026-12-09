@extends('layouts.app')

@section('title', 'Tambah Pakaian - Rona Busana')

@section('content')
<div style="max-width:700px; margin:auto;">
    <h1 style="color:#654321;">Tambah Pakaian</h1>

    @if($errors->any())
        <div style="background:#f8d7da; padding:12px; border-radius:6px; margin-bottom:15px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pakaian.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:15px;">
            <label>Nama Pakaian</label>
            <input type="text" name="nama_pakaian" value="{{ old('nama_pakaian') }}" required
                   style="width:100%; padding:10px; margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Kategori</label>
            <select name="kategori_pakaian_id" required style="width:100%; padding:10px; margin-top:5px;">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_pakaian_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

@if(auth()->user()->role->nama_role === 'Superadmin')
    <div style="margin-bottom:15px;">
        <label>Vendor Pemilik Pakaian</label>

        <select name="vendor_id" required
                style="width:100%; padding:10px; margin-top:5px;">
            <option value="">-- Pilih Vendor --</option>

            @foreach($vendors as $vendor)
                <option value="{{ $vendor->id }}"
                    {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                    {{ $vendor->name }} ({{ $vendor->email }})
                </option>
            @endforeach
        </select>

        @if($vendors->isEmpty())
            <small style="color:red;">
                Belum ada akun Vendor. Buat akun Vendor terlebih dahulu.
            </small>
        @endif
    </div>
@endif

        <div style="margin-bottom:15px;">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" style="width:100%; padding:10px; margin-top:5px;">{{ old('deskripsi') }}</textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label>Ukuran</label>
            <input type="text" name="ukuran" value="{{ old('ukuran') }}"
                   placeholder="Contoh: S, M, L, XL"
                   style="width:100%; padding:10px; margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Harga Sewa (Rp)</label>
            <input type="number" name="harga_sewa" value="{{ old('harga_sewa', 0) }}" min="0" required
                   style="width:100%; padding:10px; margin-top:5px;">
        </div>

        <div style="margin-bottom:20px;">
            <label>Stok</label>
            <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                   style="width:100%; padding:10px; margin-top:5px;">
        </div>

        <button type="submit" style="background:#795548; color:white; padding:11px 20px; border:0; border-radius:5px;">
            Simpan
        </button>

        <a href="{{ route('pakaian.index') }}" style="margin-left:10px;">Kembali</a>
    </form>
</div>
@endsection
