
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stokita</title>

    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7f5;
            color: #333;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #248653;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .brand {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 11px;
            margin-bottom: 45px;
            color: #d9eee1;
            font-weight: 400;
        }

        .menu a {
            display: block;
            padding: 14px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #196b40;
        }

        .main-content {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 26px;
            font-weight: 600;
            color: #24583b;
            letter-spacing: -0.5px;
        }

        .header p {
            color: #888;
            margin-top: 8px;
            font-size: 12px;
            font-weight: 400;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            color: #248653;
            font-size: 12px;
            font-weight: 600;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .card p {
            color: #888;
            font-size: 12px;
            font-weight: 400;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #248653;
            font-size: 29px;
            font-weight: 600;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            min-height: 220px;
        }

        .content-box h3 {
            color: #24583b;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .content-box p {
            color: #999;
            font-size: 12px;
            font-weight: 400;
        }

        .logout-button {
            margin-top: 30px;
            width: 100%;
            padding: 12px;
            background: #196b40;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #145a35;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 180px;
            }

            .main-content {
                margin-left: 180px;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">STOKITA</div>
        <div class="subtitle">Management Stok Warung Mini</div>

        <nav class="menu">
            <a href="/dashboard" class="active">Dashboard</a>
            <a href="{{ route('barang.index') }}">Data Produk</a>
            <a href="{{ route('kategori.index') }}">Data Kategori</a>
            <a href="{{ route('barang.stok-menipis') }}">Stok Menipis</a>
            <a href="#">Data Transaksi</a>
            <a href="#">Laporan</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>
    </aside>

    <main class="main-content">

        <div class="header">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang, {{ Auth::user()->name }}! Selamat beraktivitas.</p>
            </div>

            <div class="admin">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="cards">
            <div class="card">
                <p>Total Produk</p>
                <h2>{{ $totalProduk }}</h2>
            </div>

            <div class="card">
                <p>Stok Tersedia</p>
                <h2>{{ $stokTersedia }}</h2>
            </div>

            <div class="card">
                <p>Total Transaksi</p>
                <h2>0</h2>
            </div>
        </div>

        <div class="content-box">
            <h3>Ringkasan Stok</h3>
            <p>Grafik ringkasan stok akan ditampilkan di sini.</p>
        </div>

    </main>

</body>
</html>
