<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - STOKITA</title>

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
            <a href="/dashboard">Dashboard</a>
            <a href="{{ route('barang.index') }}">Data Produk</a>
            <a href="{{ route('kategori.index') }}" class="active">Data Kategori</a>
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
                <h1>Edit Kategori</h1>
                <p>Ubah informasi kategori.</p>
            </div>

            <div class="admin">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="form-box">

            <form action="{{ route('kategori.update', $kategori) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
                    @error('nama_kategori')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">Simpan Perubahan</button>
                    <a href="{{ route('kategori.index') }}" class="back-button">Kembali</a>
                </div>

            </form>

        </div>
    </main>

</body>
</html>