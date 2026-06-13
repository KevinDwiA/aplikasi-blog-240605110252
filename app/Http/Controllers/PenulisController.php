<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PenulisController extends Controller
{
    public function index()
    {
        $penulis = Penulis::orderBy('nama_depan', 'asc')->get();

        return view('penulis.index', compact('penulis'));
    }

    public function create()
    {
        return view('penulis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'required|string|max:100',
            'user_name' => 'required|string|max:50|unique:penulis,user_name',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,svg|max:2048',
        ]);

        $namaFoto = 'default.svg';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = uniqid() . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads_penulis');

            if (!File::isDirectory($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            $file->move($tujuan, $namaFoto);
        }

        Penulis::create([
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
            'password' => bcrypt($request->password),
            'foto' => $namaFoto,
        ]);

        return redirect()->route('penulis.index')->with('sukses', 'Penulis berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $penulis = Penulis::findOrFail($id);

        return view('penulis.edit', compact('penulis'));
    }

    public function update(Request $request, string $id)
    {
        $penulis = Penulis::findOrFail($id);

        $request->validate([
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'required|string|max:100',
            'user_name' => 'required|string|max:50|unique:penulis,user_name,' . $id,
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,svg|max:2048',
        ]);

        $data = [
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        if ($request->hasFile('foto')) {
            if ($penulis->foto !== 'default.svg') {
                File::delete(public_path('uploads_penulis/' . $penulis->foto));
            }

            $file = $request->file('foto');
            $namaFoto = uniqid() . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads_penulis');

            if (!File::isDirectory($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            $file->move($tujuan, $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $penulis->update($data);

        return redirect()->route('penulis.index')->with('sukses', 'Penulis berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $penulis = Penulis::findOrFail($id);

        try {
            if ($penulis->foto !== 'default.svg') {
                File::delete(public_path('uploads_penulis/' . $penulis->foto));
            }

            $penulis->delete();

            return redirect()->route('penulis.index')->with('sukses', 'Penulis berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('penulis.index')->with('gagal', 'Penulis gagal dihapus karena masih memiliki artikel.');
        }
    }
}
