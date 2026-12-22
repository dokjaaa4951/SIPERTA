<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $fillable = ['spbu_id', 'user_id', 'status', 'sumber', 'status_verifikasi'];

    public function spbu(): BelongsTo
    {
        return $this->belongsTo(Spbu::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
