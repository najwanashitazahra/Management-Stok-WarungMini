<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - STOKITA</title>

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
                <h1>Edit Barang</h1>
                <p>Ubah informasi barang yang sudah tersimpan.</p>
            </div>

            <div class="admin">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="form-box">

            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}">
                    @error('kode_barang')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}">
                    @error('nama_barang')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}">
                    @error('kategori')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok', $barang->stok) }}">
                    @error('stok')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}">
                    @error('satuan')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" min="0" value="{{ old('harga', $barang->harga) }}">
                    @error('harga')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">Simpan Perubahan</button>
                    <a href="{{ route('barang.index') }}" class="back-button">Kembali</a>
                </div>

            </form>

        </div>
    </main>

</body>
</html>
