<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use App\Models\Penulis;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $penulis = Penulis::create([
            'nama_depan' => 'Admin',
            'nama_belakang' => 'Blog',
            'user_name' => 'admin',
            'password' => Hash::make('password'),
            'foto' => 'default.svg',
        ]);

        $kategori = collect([
            ['nama_kategori' => 'Teknologi', 'keterangan' => 'Artikel terbaru seputar teknologi web.'],
            ['nama_kategori' => 'Pemrograman', 'keterangan' => 'Artikel tentang Laravel, MVC, ORM, dan Blade.'],
            ['nama_kategori' => 'Tutorial', 'keterangan' => 'Panduan praktis pengembangan aplikasi web.'],
            ['nama_kategori' => 'Tips & Trick', 'keterangan' => 'Tips singkat untuk pengembangan web.'],
        ])->map(fn ($item) => KategoriArtikel::create($item));

        $judul = [
            'Pengenalan Framework Laravel untuk Pemula',
            'Memahami Konsep MVC dalam Pengembangan Web',
            'Eloquent ORM dan Relasi Antar Tabel di Laravel',
            'Blade Template Engine di Laravel',
            'Middleware dan Autentikasi di Laravel',
            'Membuat Halaman Admin yang Rapi',
            'Mengelola Upload Gambar Artikel',
            'Tips Menulis Kode Laravel Lebih Terstruktur',
            'Membuat Route dan Controller di Laravel',
            'Validasi Form pada Aplikasi Blog',
            'Membuat Layout Blade yang Konsisten',
            'Menampilkan Artikel Terkait Berdasarkan Kategori',
        ];

        foreach ($judul as $i => $itemJudul) {
            Artikel::create([
                'id_penulis' => $penulis->id,
                'id_kategori' => $kategori[$i % $kategori->count()]->id,
                'judul' => $itemJudul,
                'isi' => $itemJudul . " merupakan materi pengembangan aplikasi web menggunakan Laravel. Artikel ini membahas konsep penting yang membantu pengembang membangun aplikasi web secara lebih cepat, rapi, dan terstruktur.\n\nKonten ini digunakan untuk mendemonstrasikan halaman pengunjung, filter kategori, halaman detail, dan widget artikel terkait pada UAS Pemrograman Web.",
                'gambar' => 'default.svg',
                'hari_tanggal' => now()->timezone('Asia/Jakarta')->subDays($i)->locale('id')->isoFormat('D MMMM Y'),
            ]);
        }
    }
}
