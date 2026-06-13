<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikel = Artikel::with('penulis', 'kategori')->orderBy('id', 'desc')->get();

        return view('artikel.index', compact('artikel'));
    }

    public function create()
    {
        $kategori = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();

        return view('artikel.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'id_kategori' => 'required|exists:kategori_artikel,id',
            'gambar' => 'required|file|mimes:jpg,jpeg,png,gif,webp,svg|max:2048',
        ]);

        $file = $request->file('gambar');
        $namaFile = uniqid() . '.' . $file->getClientOriginalExtension();
        $tujuan = public_path('uploads_artikel');

        if (!File::isDirectory($tujuan)) {
            File::makeDirectory($tujuan, 0755, true);
        }

        $file->move($tujuan, $namaFile);

        Artikel::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_penulis' => Auth::user()->id,
            'id_kategori' => $request->id_kategori,
            'gambar' => $namaFile,
            'hari_tanggal' => now()->timezone('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y | HH:mm'),
        ]);

        return redirect()->route('artikel.index')->with('sukses', 'Artikel berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        $kategori = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();

        return view('artikel.edit', compact('artikel', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'id_kategori' => 'required|exists:kategori_artikel,id',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,svg|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->id_kategori,
        ];

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar !== 'default.svg') {
                File::delete(public_path('uploads_artikel/' . $artikel->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = uniqid() . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads_artikel');

            if (!File::isDirectory($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            $file->move($tujuan, $namaFile);
            $data['gambar'] = $namaFile;
        }

        $artikel->update($data);

        return redirect()->route('artikel.index')->with('sukses', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar !== 'default.svg') {
            File::delete(public_path('uploads_artikel/' . $artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('artikel.index')->with('sukses', 'Artikel berhasil dihapus.');
    }
}
