<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    private $pesan = [
        'nama_kategori.required' => 'Nama kategori wajib diisi.',
        'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
        'nama_kategori.unique' => 'Nama kategori sudah ada.',
    ];

    public function index()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
        ], $this->pesan);

        Kategori::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,' . $kategori->id,
        ], $this->pesan);

        DB::transaction(function () use ($kategori, $data) {
            DB::table('barangs')
                ->where('kategori', $kategori->nama_kategori)
                ->update(['kategori' => $data['nama_kategori']]);

            $kategori->update($data);
        });

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(Kategori $kategori)
    {
        if (DB::table('barangs')->where('kategori', $kategori->nama_kategori)->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih dipakai barang.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}