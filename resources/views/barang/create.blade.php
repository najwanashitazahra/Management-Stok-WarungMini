<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - STOKITA</title>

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
            <a href="{{ route('barang.index') }}" class="active">Data Produk</a>
            <a href="{{ route('kategori.index') }}">Data Kategori</a>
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
                <h1>Tambah Barang</h1>
                <p>Masukkan informasi barang baru ke dalam sistem.</p>
            </div>

            <div class="admin">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="form-box">

            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" placeholder="Contoh: BRG001">
                    @error('kode_barang')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Masukkan nama barang">
                    @error('nama_barang')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Makanan">
                    @error('kategori')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" placeholder="Masukkan jumlah stok">
                    @error('stok')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan') }}" placeholder="Contoh: pcs, botol, bungkus">
                    @error('satuan')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" placeholder="Masukkan harga barang">
                    @error('harga')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">Simpan Barang</button>
                    <a href="{{ route('barang.index') }}" class="back-button">Kembali</a>
                </div>

            </form>

        </div>
    </main>

</body>
</html>
