
@extends('layouts.app')

@section('title', 'Dashboard - Rona Busana')

@section('content')

<div class="welcome">
    <span class="role">
        {{ Auth::user()->role?->nama_role ?? 'Belum memiliki role' }}
    </span>

    <h1>Halo, {{ Auth::user()->name }}!</h1>

    <p>Selamat datang di Dashboard Rona Busana.</p>
</div>

@php
    $role = Auth::user()->role?->nama_role;
@endphp

<div class="cards">

    @if ($role === 'Superadmin')


<a href="{{ route('kategori-pakaian.index') }}" class="card" style="text-decoration: none; color: inherit; display: block;">
    <h3>Kelola Kategori Pakaian</h3>
    <p>Menambahkan dan mengelola kategori pakaian seperti kebaya, pakaian adat, dan kostum tari.</p>
</a>

        <a href="{{ route('superadmin.users.index') }}"
           class="card"
           style="text-decoration:none;color:inherit;display:block;">
            <h3>Kelola Pengguna</h3>
            <p>Melihat dan mengelola akun pengguna dalam sistem.</p>
        </a>

        <a href="{{ route('superadmin.vendors.index') }}"
           class="card"
           style="text-decoration:none;color:inherit;display:block;">
            <h3>Kelola Vendor</h3>
            <p>Mengelola data vendor yang terdaftar.</p>
        </a>

                <a href="{{ route('superadmin.penyewaan.index') }}"
           class="card"
           style="text-decoration:none;color:inherit;display:block;">
            <h3>Data Penyewaan</h3>
            <p>Memantau seluruh aktivitas penyewaan pakaian.</p>
        </a>


    @elseif ($role === 'Vendor')

        <a href="{{ route('pakaian.index') }}" class="card" style="text-decoration: none; color: inherit; display: block;">
    <h3>Kelola Pakaian</h3>
    <p>Menambahkan dan mengelola pakaian yang disewakan.</p>
</a>

        <a href="{{ route('pemesanan-vendor.index') }}"
   class="card"
   style="text-decoration:none;color:inherit;display:block;">
    <h3>Pesanan Masuk</h3>
    <p>Melihat pesanan penyewaan dari pelanggan.</p>
</a>

       <a href="{{ route('pengembalian.index') }}"
   class="card"
   style="text-decoration:none;color:inherit;display:block;">
    <h3>Pengembalian</h3>
    <p>Memantau proses pengembalian pakaian.</p>
</a>

@elseif ($role === 'Pengguna')

    <a href="{{ route('pemesanan.create') }}"
       class="card"
       style="text-decoration:none;color:inherit;display:block;">
        <h3>Katalog Pakaian</h3>
        <p>Melihat berbagai pilihan pakaian adat yang tersedia untuk disewa.</p>
    </a>

    <a href="{{ route('pemesanan.index') }}"
       class="card"
       style="text-decoration:none;color:inherit;display:block;">
        <h3>Pesanan Saya</h3>
        <p>Melihat riwayat dan status pemesanan pakaian.</p>
    </a>

    <a href="{{ route('review.index') }}"
   class="card"
   style="text-decoration:none;color:inherit;display:block;">
    <h3>Review</h3>
    <p>Memberikan ulasan dan penilaian setelah menyewa pakaian.</p>
    <small>Berikan rating dan komentar atas pengalaman penyewaan kamu.</small>
    </a>


    @else

        <div class="card">
            <h3>Akun Belum Diatur</h3>
            <p>Role akun belum tersedia. Silakan hubungi administrator.</p>
        </div>

    @endif

</div>

@endsection
