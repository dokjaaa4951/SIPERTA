<?php
namespace App\Services\Pelapor;

use App\Models\Laporan;
use App\Models\Spbu;
use App\Models\User;

// Laporan petugas langsung mengubah status resmi, hanya untuk SPBU miliknya
class PetugasPelapor implements Pelapor
{
    public function laporkan(User $user, Spbu $spbu, string $status): Laporan
    {
        abort_if((int) $user->spbu_id !== (int) $spbu->id, 403, 'Petugas hanya boleh melapor untuk SPBU-nya sendiri.');
        $laporan = Laporan::create(['spbu_id' => $spbu->id, 'user_id' => $user->id, 'status' => $status, 'sumber' => 'petugas']);
        $spbu->update(['status' => $status]);
        return $laporan;
    }
}
