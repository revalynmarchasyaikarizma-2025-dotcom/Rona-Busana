
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rona Busana | Sewa Pakaian</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #faf8f4;
            color: #3d3028;
        }

        header {
            background: #fff;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee8df;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #76533d;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #51443a;
            font-size: 14px;
        }

        nav a:hover {
            color: #a47753;
        }

        .btn {
            display: inline-block;
            background: #76533d;
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn:hover {
            background: #5d402e;
        }

        .hero {
            padding: 75px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            background: #f0e9df;
        }

        .hero-content {
            max-width: 500px;
        }

        .hero-content h1 {
            font-size: 42px;
            line-height: 1.3;
            margin-bottom: 18px;
            color: #604531;
        }

        .hero-content p {
            line-height: 1.8;
            color: #75675b;
            margin-bottom: 25px;
        }

        .hero img {
            width: 45%;
            height: 340px;
            object-fit: cover;
            border-radius: 10px;
        }

        .section {
            padding: 60px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-title h2 {
            font-size: 28px;
            color: #604531;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #85786d;
            font-size: 14px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #eee8df;
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-info {
            padding: 18px;
        }

        .product-info h3 {
            margin-bottom: 8px;
            color: #604531;
        }

        .product-info p {
            font-size: 13px;
            color: #817469;
            line-height: 1.6;
        }

        .about {
            background: #f0e9df;
            text-align: center;
            padding: 55px 15%;
        }

        .about h2 {
            color: #604531;
            margin-bottom: 15px;
        }

        .about p {
            color: #75675b;
            line-height: 1.8;
        }

        footer {
            background: #604531;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .hero {
                flex-direction: column;
                padding: 45px 7%;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .hero img {
                width: 100%;
                height: 250px;
            }

            .products {
                grid-template-columns: 1fr;
            }

            .about {
                padding: 45px 8%;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <header>
        <div class="logo">Rona Busana.</div>

        <nav>
            <a href="/">Beranda</a>
            <a href="#koleksi">Koleksi</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn">Register</a>
        </nav>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Tampil Menawan di Setiap Momen</h1>

            <p>
                Temukan berbagai pilihan pakaian untuk acara spesialmu.
                Sewa pakaian favorit dengan mudah, praktis, dan terjangkau
                bersama Rona Busana.
            </p>

            <a href="#koleksi" class="btn">Lihat Koleksi</a>
        </div>

        <img
            src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=900"
            alt="Koleksi pakaian Rona Busana">
    </section>

    <!-- Koleksi -->
    <section class="section" id="koleksi">
        <div class="section-title">
            <h2>Koleksi Pakaian</h2>
            <p>Pilihan pakaian untuk berbagai kebutuhan acaramu.</p>
        </div>

        <div class="products">

            <div class="product-card">
                <img
                    src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=700"
                    alt="Gaun">
                <div class="product-info">
                    <h3>Gaun Elegan</h3>
                    <p>Pilihan pakaian untuk acara formal dan pesta.</p>
                </div>
            </div>

            <div class="product-card">
                <img
                    src="https://images.unsplash.com/photo-1566206091558-7f218b696731?w=700"
                    alt="Busana wanita">
                <div class="product-info">
                    <h3>Busana Formal</h3>
                    <p>Penampilan rapi dan elegan untuk acara spesial.</p>
                </div>
            </div>

            <div class="product-card">
                <img
                    src="https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=700"
                    alt="Pakaian">
                <div class="product-info">
                    <h3>Koleksi Fashion</h3>
                    <p>Berbagai pilihan pakaian sesuai kebutuhanmu.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Tentang Kami -->
    <section class="about" id="tentang">
        <h2>Tentang Rona Busana</h2>

        <p>
            Rona Busana merupakan platform penyewaan pakaian berbasis web
            yang memudahkan pengguna menemukan dan menyewa pakaian
            sesuai kebutuhan. Kami menghubungkan pelanggan dengan vendor
            penyedia pakaian dalam satu platform.
        </p>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Rona Busana. All Rights Reserved.</p>
    </footer>

</body>
</html>
