
@extends('layouts.app')

@section('title', 'Edit Akun - Rona Busana')

@section('content')
<div style="max-width:700px;margin:auto;">
    <h1 style="color:#654321;">Edit Akun</h1>
    <p>Perbarui informasi akun {{ $user->name }}.</p>

    @if($errors->any())
        <div style="background:#f8d7da;padding:12px;margin-bottom:15px;border-radius:6px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('superadmin.users.update', $user->id) }}"
          method="POST"
          style="background:white;padding:25px;border-radius:8px;">

        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label>Nama Lengkap</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}"
                   required maxlength="255"
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   required
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Password Baru (kosongkan jika tidak diganti)</label>
            <input type="password" name="password"
                   minlength="8"
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:20px;">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation"
                   minlength="8"
                   style="width:100%;padding:10px;box-sizing:border-box;">
        </div>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ $user->role->nama_role === 'Vendor' ? route('superadmin.vendors.index') : route('superadmin.users.index') }}">
            Batal
        </a>
    </form>
</div>
@endsection
