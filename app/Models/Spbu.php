<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Spbu extends Model
{
    protected $table = 'spbu';
    protected $fillable = ['nama', 'alamat', 'lat', 'lng', 'status'];

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    // Laporan warga paling baru
    public function laporanWargaTerbaru(): HasOne
    {
        return $this->hasOne(Laporan::class)->ofMany(['id' => 'max'], fn ($q) => $q->where('sumber', 'warga'));
    }
}
