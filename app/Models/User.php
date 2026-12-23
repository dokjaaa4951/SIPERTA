<?php
namespace App\Models;

use App\Services\Pelapor\Pelapor;
use App\Services\Pelapor\PetugasPelapor;
use App\Services\Pelapor\WargaPelapor;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'peran', 'spbu_id'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        // Pastikan tanggal dan kata sandi dikonversi oleh Eloquent dengan tipe yang sesuai.
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    // Polimorfisme: perilaku melapor ditentukan oleh peran pengguna
    public function pelapor(): Pelapor
    {
        // Keduanya memenuhi kontrak Pelapor, tetapi menerapkan aturan laporan yang berbeda.
        return $this->peran === 'petugas' ? new PetugasPelapor() : new WargaPelapor();
    }
}
