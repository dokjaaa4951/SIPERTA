<?php
namespace App\Services\Pelapor;

use App\Models\Laporan;
use App\Models\Spbu;
use App\Models\User;

// Laporan warga hanya dicatat sebagai masukan, status resmi SPBU tidak berubah
class WargaPelapor implements Pelapor
{
    public function laporkan(User $user, Spbu $spbu, string $status): Laporan
    {
        return Laporan::create([
            'spbu_id' => $spbu->id,
            'user_id' => $user->id,
            'status' => $status,
            'sumber' => 'warga',
            'status_verifikasi' => 'menunggu',
        ]);
    }
}
