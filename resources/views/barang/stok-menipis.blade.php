
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Menipis - STOKITA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
</head>
<body>

    <aside class="sidebar">
        <div class="brand">STOKITA</div>
        <div class="subtitle">Management Stok Warung Mini</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('barang.index') }}">Data Produk</a>
            <a href="{{ route('kategori.index') }}">Data Kategori</a>
            <a href="{{ route('barang.stok-menipis') }}" class="active">Stok Menipis</a>
            <a href="#">Data Transaksi</a>
            <a href="#">Laporan</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </aside>

    <main class="main-content">

        <div class="header">
            <div>
                <h1>Stok Menipis</h1>
                <p>Daftar barang dengan jumlah stok 10 atau kurang.</p>
            </div>

            <div class="admin">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="content-box">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($barangs as $barang)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori }}</td>
                            <td>{{ $barang->stok }}</td>
                            <td>{{ $barang->satuan }}</td>
                            <td>
                                @if($barang->stok == 0)
                                    <span style="color: red; font-weight: bold;">Stok Habis</span>
                                @else
                                    <span style="color: #d97706; font-weight: bold;">Stok Menipis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada barang dengan stok menipis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </main>

</body>
</html>
