<?php
namespace App\Services\Pelapor;

use App\Models\Laporan;
use App\Models\Spbu;
use App\Models\User;

// Abstraksi: kontrak yang harus dipenuhi semua jenis pelapor
interface Pelapor
{
    public function laporkan(User $user, Spbu $spbu, string $status): Laporan;
}
