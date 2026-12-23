<?php
namespace App\Services\Pelapor;

use App\Models\Laporan;
use App\Models\Spbu;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Laporan petugas langsung mengubah status resmi, hanya untuk SPBU miliknya
class PetugasPelapor implements Pelapor
{
    public function laporkan(User $user, Spbu $spbu, string $status): Laporan
    {
        // Petugas hanya boleh mengubah status untuk SPBU yang menjadi tanggung jawabnya.
        abort_if((int) $user->spbu_id !== (int) $spbu->id, 403, 'Petugas hanya boleh melapor untuk SPBU-nya sendiri.');
        $laporan = Laporan::create([
            'spbu_id' => $spbu->id,
            'user_id' => $user->id,
            'status' => $status,
            'sumber' => 'petugas',
            'status_verifikasi' => 'menunggu',
        ]);
        // Laporan petugas langsung menjadi status resmi SPBU.
        $spbu->update(['status' => $status]);
        return $laporan;
    }

    public function verifikasi(User $user, Laporan $laporan): Laporan
    {
        // Verifikasi menerima laporan warga dan memperbarui status resmi SPBU.
        return $this->prosesLaporanWarga($user, $laporan, 'diterima');
    }

    public function tolak(User $user, Laporan $laporan): Laporan
    {
        // Penolakan mengubah status verifikasi tanpa mengubah status resmi SPBU.
        return $this->prosesLaporanWarga($user, $laporan, 'ditolak');
    }

    private function prosesLaporanWarga(User $user, Laporan $laporan, string $statusVerifikasi): Laporan
    {
        // Validasi peran sebelum memproses laporan agar operasi hanya dilakukan petugas.
        abort_if($user->peran !== 'petugas', 403, 'Hanya petugas yang dapat memproses laporan warga.');

        return DB::transaction(function () use ($user, $laporan, $statusVerifikasi) {
            // Kunci baris selama pemeriksaan agar dua petugas tidak memprosesnya bersamaan.
            $laporan = Laporan::whereKey($laporan->id)->lockForUpdate()->firstOrFail();

            abort_if(
                $laporan->sumber !== 'warga' || (int) $laporan->spbu_id !== (int) $user->spbu_id,
                403,
                'Petugas hanya boleh memproses laporan warga untuk SPBU-nya sendiri.'
            );
            abort_unless($laporan->status_verifikasi === 'menunggu', 409, 'Laporan ini sudah diproses.');

            $laporan->update(['status_verifikasi' => $statusVerifikasi]);
            // Hanya laporan yang diterima yang diterapkan sebagai status resmi SPBU.
            if ($statusVerifikasi === 'diterima') {
                $laporan->spbu()->update(['status' => $laporan->status]);
            }

            return $laporan->load(['user:id,name', 'spbu:id,nama']);
        });
    }
}
