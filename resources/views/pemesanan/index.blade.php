
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan | Rona Busana</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f8f5ef;
            color: #49372d;
        }

        header {
            background: #fff;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #76533e;
        }

        nav a {
            text-decoration: none;
            color: #594437;
            margin-left: 25px;
            font-size: 14px;
        }

        .hero {
            background: #e9ded0;
            padding: 55px 7%;
            text-align: center;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #705c4d;
        }

        .container {
            padding: 45px 7%;
        }

        .filter {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 25px 0 35px;
        }

        .filter input,
        .filter select {
            padding: 13px;
            border: 1px solid #d6c7b8;
            border-radius: 8px;
            background: white;
            color: #49372d;
            outline: none;
        }

        .filter input {
            flex: 1;
            min-width: 200px;
        }

        .filter select {
            min-width: 180px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin-bottom: 8px;
        }

        .category {
            font-size: 13px;
            color: #92745e;
            margin-bottom: 12px;
        }

        .price {
            font-weight: bold;
            color: #8b5e3c;
            margin-bottom: 15px;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 11px;
            background: #79563f;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .btn:hover {
            background: #5d4030;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #79563f;
            color: white;
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 7px;
            }

            .hero h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Rona Busana</div>

    <nav>
        <a href="/">Beranda</a>
        <a href="{{ route('pemesanan.index') }}">Pemesanan</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>
</header>

<section class="hero">
    <h1>Temukan Busana Impianmu</h1>
    <p>Pilih pakaian terbaik untuk melengkapi momen spesialmu.</p>
</section>

<main class="container">

    <h2>Koleksi Pakaian</h2>
    <p style="margin-top: 8px; color: #806b5a;">
        Temukan pakaian yang sesuai dengan kebutuhanmu.
    </p>

    <div class="filter">
        <input type="text" placeholder="Cari nama pakaian...">

        <select>
            <option value="">Semua Kategori</option>
            <option>Kebaya</option>
            <option>Gaun</option>
            <option>Pakaian Adat</option>
            <option>Kostum</option>
        </select>

        <select>
            <option value="">Semua Kota</option>
            <option>Surabaya</option>
            <option>Sidoarjo</option>
            <option>Gresik</option>
        </select>
    </div>

    <div class="products">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600" alt="Gaun elegan">
            <div class="card-content">
                <h3>Gaun Elegan</h3>
                <p class="category">Kategori: Gaun</p>
                <p class="price">Rp150.000 / hari</p>
                <a href="#" class="btn">Pesan Sekarang</a>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1590736969955-71cc94901144?w=600" alt="Kebaya">
            <div class="card-content">
                <h3>Kebaya Modern</h3>
                <p class="category">Kategori: Kebaya</p>
                <p class="price">Rp120.000 / hari</p>
                <a href="#" class="btn">Pesan Sekarang</a>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=600" alt="Dress pesta">
            <div class="card-content">
                <h3>Dress Pesta</h3>
                <p class="category">Kategori: Gaun</p>
                <p class="price">Rp175.000 / hari</p>
                <a href="#" class="btn">Pesan Sekarang</a>
            </div>
        </div>

    </div>

</main>

<footer>
    <p>&copy; 2026 Rona Busana. All Rights Reserved.</p>
</footer>

</body>
</html>
