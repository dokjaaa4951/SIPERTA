<?php
namespace Database\Seeders;

use App\Models\Spbu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Baca data SPBU dari CSV (ganti ',' menjadi ';' jika CSV-mu memakai titik koma)
        // Setiap baris data akan dipakai untuk membuat SPBU dan akun petugas yang bertugas di sana.
        $baris = array_map(fn ($l) => str_getcsv($l, ','),
            file(database_path('data/spbu.csv'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        array_shift($baris); // buang baris judul

        foreach ($baris as $b) {
            // Gunakan ID SPBU yang baru dibuat untuk mengaitkan akun petugas dengannya.
    $spbu = Spbu::create([
        'nama' => trim($b[0]), 'alamat' => trim($b[1]),
        'lat' => trim($b[2]), 'lng' => trim($b[3]),
        'status' => !empty(trim($b[4] ?? '')) ? strtolower(trim($b[4])) : 'tersedia',
    ]);
    User::create([
        'name' => 'Petugas ' . $spbu->nama,
        'email' => 'petugas' . $spbu->id . '@siperta.test',
        'password' => 'petugas123',
        'peran' => 'petugas',
        'spbu_id' => $spbu->id,
    ]);
}

        // Tambahkan satu akun warga dan satu akun petugas contoh untuk keperluan awal aplikasi.
        User::create(['name' => 'Warga Satu', 'email' => 'warga@siperta.test', 'password' => 'warga123']);
        User::create(['name' => 'Petugas Satu', 'email' => 'petugas@siperta.test', 'password' => 'petugas123', 'peran' => 'petugas', 'spbu_id' => 1]);
    }
}