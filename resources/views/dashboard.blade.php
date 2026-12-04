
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

        <div class="card">
            <h3>Kelola Pengguna</h3>
            <p>Melihat dan mengelola akun pengguna dalam sistem.</p>
        </div>

        <div class="card">
            <h3>Kelola Vendor</h3>
            <p>Mengelola data vendor yang terdaftar.</p>
        </div>

        <div class="card">
            <h3>Data Penyewaan</h3>
            <p>Memantau seluruh aktivitas penyewaan pakaian.</p>
        </div>

    @elseif ($role === 'Vendor')

        <div class="card">
            <h3>Kelola Pakaian</h3>
            <p>Menambahkan dan mengelola pakaian yang disewakan.</p>
        </div>

        <div class="card">
            <h3>Pesanan Masuk</h3>
            <p>Melihat pesanan penyewaan dari pelanggan.</p>
        </div>

        <div class="card">
            <h3>Pengembalian</h3>
            <p>Memantau proses pengembalian pakaian.</p>
        </div>

    @elseif ($role === 'Pengguna')

        <div class="card">
            <h3>Katalog Pakaian</h3>
            <p>Melihat berbagai pilihan pakaian yang tersedia untuk disewa.</p>
        </div>

        <div class="card">
            <h3>Pesanan Saya</h3>
            <p>Melihat status pemesanan dan pembayaran.</p>
        </div>

        <div class="card">
            <h3>Review</h3>
            <p>Memberikan ulasan setelah menyewa pakaian.</p>
        </div>

    @else

        <div class="card">
            <h3>Akun Belum Diatur</h3>
            <p>Role akun belum tersedia. Silakan hubungi administrator.</p>
        </div>

    @endif

</div>

@endsection
