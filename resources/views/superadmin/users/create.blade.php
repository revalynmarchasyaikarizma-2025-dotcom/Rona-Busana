
@extends('layouts.app')

@section('title', 'Tambah Akun - Rona Busana')

@section('content')
<div style="max-width:700px;margin:auto;">
    <h1 style="color:#654321;">
        Tambah {{ ucfirst($type) }}
    </h1>

    <p>Masukkan informasi akun baru Rona Busana.</p>

    @if($errors->any())
        <div style="background:#f8d7da;padding:12px;margin-bottom:15px;border-radius:6px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $type === 'vendor' ? route('superadmin.vendors.store') : route('superadmin.users.store') }}"
          method="POST"
          style="background:white;padding:25px;border-radius:8px;">

        @csrf

        <div style="margin-bottom:15px;">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   required maxlength="255"
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   required
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Password</label>
            <input type="password" name="password" required minlength="8"
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:20px;">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required minlength="8"
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <button type="submit"
                style="background:#654321;color:white;padding:11px 20px;border:0;border-radius:5px;cursor:pointer;">
            Simpan Akun
        </button>

        <a href="{{ $type === 'vendor' ? route('superadmin.vendors.index') : route('superadmin.users.index') }}"
           style="margin-left:10px;color:#654321;">
            Batal
        </a>
    </form>
</div>
@endsection
