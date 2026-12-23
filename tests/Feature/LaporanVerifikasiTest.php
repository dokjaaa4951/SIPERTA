<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\Spbu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_warga_menunggu_verifikasi_dan_tidak_mengubah_status_spbu(): void
    {
        // Laporan warga tersimpan sebagai menunggu dan tidak langsung mengubah status resmi.
        $spbu = $this->buatSpbu('habis');
        $warga = $this->buatUser('warga');

        $this->actingAs($warga, 'sanctum')
            ->postJson('/api/laporan', ['spbu_id' => $spbu->id, 'status' => 'tersedia'])
            ->assertCreated()
            ->assertJsonPath('status_verifikasi', 'menunggu');

        $this->assertDatabaseHas('laporan', [
            'spbu_id' => $spbu->id,
            'status' => 'tersedia',
            'status_verifikasi' => 'menunggu',
            'sumber' => 'warga',
        ]);
        $this->assertSame('habis', $spbu->fresh()->status);
    }

    public function test_hanya_petugas_yang_melihat_laporan_milik_spbu_sendiri(): void
    {
        // Pastikan petugas hanya melihat laporan dari SPBU penugasannya dan warga ditolak.
        $spbuPetugas = $this->buatSpbu();
        $spbuLain = $this->buatSpbu();
        $petugas = $this->buatUser('petugas', $spbuPetugas);
        $warga = $this->buatUser('warga');
        $milikPetugas = $this->buatLaporan($spbuPetugas, $warga);
        $milikPetugasLain = $this->buatLaporan($spbuLain, $warga);

        $this->actingAs($petugas, 'sanctum')
            ->getJson('/api/petugas/laporan')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $milikPetugas->id);

        $this->actingAs($warga, 'sanctum')
            ->getJson('/api/petugas/laporan')
            ->assertForbidden();

        $this->actingAs($petugas, 'sanctum')
            ->patchJson("/api/petugas/laporan/{$milikPetugasLain->id}/verifikasi")
            ->assertForbidden();
    }

    public function test_verifikasi_memperbarui_status_spbu_dan_laporan_tidak_dapat_diproses_ulang(): void
    {
        // Verifikasi menerapkan status warga ke SPBU, dan laporan tidak bisa diproses dua kali.
        $spbu = $this->buatSpbu('habis');
        $petugas = $this->buatUser('petugas', $spbu);
        $warga = $this->buatUser('warga');
        $laporan = $this->buatLaporan($spbu, $warga, 'menipis');

        $this->actingAs($petugas, 'sanctum')
            ->patchJson("/api/petugas/laporan/{$laporan->id}/verifikasi")
            ->assertOk()
            ->assertJsonPath('status_verifikasi', 'diterima');

        $this->assertSame('menipis', $spbu->fresh()->status);
        $this->assertSame('diterima', $laporan->fresh()->status_verifikasi);

        $this->patchJson("/api/petugas/laporan/{$laporan->id}/tolak")->assertStatus(409);
        $this->assertSame('diterima', $laporan->fresh()->status_verifikasi);
    }

    public function test_penolakan_tidak_mengubah_status_spbu_dan_petugas_tetap_dapat_mengubahnya_langsung(): void
    {
        // Penolakan mempertahankan status SPBU, sementara laporan langsung petugas tetap berlaku.
        $spbu = $this->buatSpbu('tersedia');
        $petugas = $this->buatUser('petugas', $spbu);
        $warga = $this->buatUser('warga');
        $laporan = $this->buatLaporan($spbu, $warga, 'habis');

        $this->actingAs($petugas, 'sanctum')
            ->patchJson("/api/petugas/laporan/{$laporan->id}/tolak")
            ->assertOk()
            ->assertJsonPath('status_verifikasi', 'ditolak');

        $this->assertSame('tersedia', $spbu->fresh()->status);

        $this->postJson('/api/laporan', ['spbu_id' => $spbu->id, 'status' => 'menipis'])->assertCreated();
        $this->assertSame('menipis', $spbu->fresh()->status);
    }

    private function buatSpbu(string $status = 'tersedia'): Spbu
    {
        // Buat SPBU khusus untuk skenario uji agar tiap tes terisolasi.
        return Spbu::create([
            'nama' => 'SPBU ' . fake()->unique()->numerify('###'),
            'alamat' => 'Jalan Uji',
            'lat' => -6.2,
            'lng' => 106.8,
            'status' => $status,
        ]);
    }

    private function buatUser(string $peran, ?Spbu $spbu = null): User
    {
        // Buat pengguna warga atau petugas, dengan penugasan SPBU opsional.
        return User::create([
            'name' => ucfirst($peran) . ' Uji',
            'email' => $peran . fake()->unique()->numerify('###') . '@siperta.test',
            'password' => 'password',
            'peran' => $peran,
            'spbu_id' => $spbu?->id,
        ]);
    }

    private function buatLaporan(Spbu $spbu, User $warga, string $status = 'tersedia'): Laporan
    {
        // Siapkan laporan warga yang belum diproses sebagai data awal pengujian.
        return Laporan::create([
            'spbu_id' => $spbu->id,
            'user_id' => $warga->id,
            'status' => $status,
            'sumber' => 'warga',
        ]);
    }
}
