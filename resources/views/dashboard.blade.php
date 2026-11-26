
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rona Busana</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f7f2ec;
            color: #49382f;
        }

        header {
            background: #795548;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        .logout button {
            background: white;
            color: #795548;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        main {
            padding: 40px 7%;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #795548;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        .card h3 {
            color: #795548;
        }

        .card p {
            color: #777;
            line-height: 1.6;
        }

        .role {
            display: inline-block;
            background: #ead9c9;
            color: #795548;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header>
    <h2>Rona Busana</h2>

    <form class="logout" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main>
    <div class="welcome">
        <span class="role">
            {{ Auth::user()->role?->nama_role ?? 'Belum memiliki role' }}
        </span>

        <h1>
            Halo, {{ Auth::user()->name }}!
        </h1>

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
</main>

</body>
</html>
