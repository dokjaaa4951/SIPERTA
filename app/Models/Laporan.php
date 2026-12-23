<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    // Gunakan nama tabel khusus dan batasi atribut yang dapat diisi massal.
    protected $table = 'laporan';
    protected $fillable = ['spbu_id', 'user_id', 'status', 'sumber', 'status_verifikasi'];

    // Setiap laporan merujuk pada satu SPBU yang dilaporkan.
    public function spbu(): BelongsTo
    {
        return $this->belongsTo(Spbu::class);
    }

    // Relasi ini menunjukkan pengguna yang membuat laporan.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
