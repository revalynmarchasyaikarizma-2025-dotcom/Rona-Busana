
@extends('layouts.app')

@section('title', 'Rona Busana | Sewa Pakaian')

@push('styles')
<style>
    main {
        padding: 0 !important;
    }

    .guest-header {
        background: #fff;
        padding: 20px 8%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee8df;
    }

    .guest-logo {
        font-size: 25px;
        font-weight: bold;
        color: #76533d;
    }

    .guest-nav {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .guest-nav a {
        text-decoration: none;
        color: #51443a;
        font-size: 14px;
    }

    .guest-nav a:hover {
        color: #a47753;
    }

    .guest-btn {
        display: inline-block;
        background: #76533d;
        color: white !important;
        padding: 11px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
    }

    .guest-btn:hover {
        background: #5d402e;
    }

    .guest-hero {
        padding: 75px 8%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 40px;
        background: #f0e9df;
    }

    .guest-hero-content {
        max-width: 500px;
    }

    .guest-hero-content h1 {
        font-size: 42px;
        line-height: 1.3;
        margin-bottom: 18px;
        color: #604531;
    }

    .guest-hero-content p {
        line-height: 1.8;
        color: #75675b;
        margin-bottom: 25px;
    }

    .guest-hero img {
        width: 45%;
        height: 340px;
        object-fit: cover;
        border-radius: 10px;
    }

    .guest-section {
        padding: 60px 8%;
        background: #faf8f4;
    }

    .guest-section-title {
        text-align: center;
        margin-bottom: 35px;
    }

    .guest-section-title h2 {
        font-size: 28px;
        color: #604531;
        margin-bottom: 10px;
    }

    .guest-section-title p {
        color: #85786d;
        font-size: 14px;
    }

    .guest-products {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .guest-product-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #eee8df;
    }

    .guest-product-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .guest-product-info {
        padding: 18px;
    }

    .guest-product-info h3 {
        margin-bottom: 8px;
        color: #604531;
    }

    .guest-product-info p {
        font-size: 13px;
        color: #817469;
        line-height: 1.6;
    }

    .guest-about {
        background: #f0e9df;
        text-align: center;
        padding: 55px 15%;
    }

    .guest-about h2 {
        color: #604531;
        margin-bottom: 15px;
    }

    .guest-about p {
        color: #75675b;
        line-height: 1.8;
    }

    .guest-footer {
        background: #604531;
        color: white;
        text-align: center;
        padding: 22px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .guest-header {
            flex-direction: column;
            gap: 18px;
        }

        .guest-nav {
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .guest-hero {
            flex-direction: column;
            padding: 45px 7%;
        }

        .guest-hero-content h1 {
            font-size: 32px;
        }

        .guest-hero img {
            width: 100%;
            height: 250px;
        }

        .guest-products {
            grid-template-columns: 1fr;
        }

        .guest-about {
            padding: 45px 8%;
        }
    }
</style>
@endpush

@section('guest-navbar')
<header class="guest-header">
    <div class="guest-logo">Rona Busana.</div>

    <nav class="guest-nav">
        <a href="/">Beranda</a>
        <a href="#koleksi">Koleksi</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}" class="guest-btn">Register</a>
    </nav>
</header>
@endsection

@section('content')

<section class="guest-hero">
    <div class="guest-hero-content">
        <h1>Tampil Menawan di Setiap Momen</h1>

        <p>
            Temukan berbagai pilihan pakaian untuk acara spesialmu.
            Sewa pakaian favorit dengan mudah, praktis, dan terjangkau
            bersama Rona Busana.
        </p>

        <a href="#koleksi" class="guest-btn">Lihat Koleksi</a>
    </div>

    <img
        src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=900"
        alt="Koleksi pakaian Rona Busana">
</section>

<section class="guest-section" id="koleksi">
    <div class="guest-section-title">
        <h2>Koleksi Pakaian</h2>
        <p>Pilihan pakaian untuk berbagai kebutuhan acaramu.</p>
    </div>

    <div class="guest-products">

        <div class="guest-product-card">
            <img
                src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=700"
                alt="Gaun">
            <div class="guest-product-info">
                <h3>Gaun Elegan</h3>
                <p>Pilihan pakaian untuk acara formal dan pesta.</p>
            </div>
        </div>

        <div class="guest-product-card">
            <img
                src="https://images.unsplash.com/photo-1566206091558-7f218b696731?w=700"
                alt="Busana wanita">
            <div class="guest-product-info">
                <h3>Busana Formal</h3>
                <p>Penampilan rapi dan elegan untuk acara spesial.</p>
            </div>
        </div>

        <div class="guest-product-card">
            <img
                src="https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=700"
                alt="Pakaian">
            <div class="guest-product-info">
                <h3>Koleksi Fashion</h3>
                <p>Berbagai pilihan pakaian sesuai kebutuhanmu.</p>
            </div>
        </div>

    </div>
</section>

<section class="guest-about" id="tentang">
    <h2>Tentang Rona Busana</h2>

    <p>
        Rona Busana merupakan platform penyewaan pakaian berbasis web
        yang memudahkan pengguna menemukan dan menyewa pakaian
        sesuai kebutuhan. Kami menghubungkan pelanggan dengan vendor
        penyedia pakaian dalam satu platform.
    </p>
</section>

<footer class="guest-footer">
    <p>&copy; 2026 Rona Busana. All Rights Reserved.</p>
</footer>

@endsection
