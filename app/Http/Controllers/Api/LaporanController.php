<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Spbu;
use App\Services\Pelapor\PetugasPelapor;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function laporanMasuk(Request $r)
    {
        $this->pastikanPetugas($r);

        return Laporan::with(['user:id,name', 'spbu:id,nama'])
            ->where('spbu_id', $r->user()->spbu_id)
            ->where('sumber', 'warga')
            ->orderByDesc('created_at')
            ->get();
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'spbu_id' => 'required|exists:spbu,id',
            'status' => 'required|in:tersedia,menipis,habis',
        ]);
        $spbu = Spbu::findOrFail($data['spbu_id']);
        $laporan = $r->user()->pelapor()->laporkan($r->user(), $spbu, $data['status']);
        return response()->json($laporan, 201);
    }

    public function verifikasi(Request $r, Laporan $laporan, PetugasPelapor $petugasPelapor)
    {
        return $petugasPelapor->verifikasi($r->user(), $laporan);
    }

    public function tolak(Request $r, Laporan $laporan, PetugasPelapor $petugasPelapor)
    {
        return $petugasPelapor->tolak($r->user(), $laporan);
    }

    private function pastikanPetugas(Request $r): void
    {
        abort_if($r->user()->peran !== 'petugas', 403, 'Hanya petugas yang dapat melihat laporan warga.');
    }
}
