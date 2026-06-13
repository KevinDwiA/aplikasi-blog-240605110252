<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;

class PengunjungController extends Controller
{
    public function beranda($kategoriId = null)
    {
        $query = Artikel::with('penulis', 'kategori')->orderBy('id', 'desc');
        $kategoriAktif = null;

        if ($kategoriId) {
            $kategoriAktif = KategoriArtikel::findOrFail($kategoriId);
            $query->where('id_kategori', $kategoriId);
        }

        $artikel = $query->limit(5)->get();
        $kategori = KategoriArtikel::withCount('artikel')->orderBy('nama_kategori', 'asc')->get();

        return view('pengunjung.beranda', compact('artikel', 'kategori', 'kategoriAktif'));
    }

    public function detail($id)
    {
        $artikel = Artikel::with('penulis', 'kategori')->findOrFail($id);

        $artikelTerkait = Artikel::with('penulis', 'kategori')
            ->where('id_kategori', $artikel->id_kategori)
            ->where('id', '!=', $artikel->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('pengunjung.detail', compact('artikel', 'artikelTerkait'));
    }
}
