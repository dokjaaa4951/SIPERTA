<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Spbu;

class SpbuController extends Controller
{
    public function index()
    {
        // Ambil semua SPBU beserta laporan warga terbaru, lalu urutkan berdasarkan nama.
        return Spbu::with('laporanWargaTerbaru')->orderBy('nama')->get();
    }

    public function show(Spbu $spbu)
    {
        // Route model binding menyediakan SPBU; muat laporan terbarunya sebelum dikirim.
        return $spbu->load('laporanWargaTerbaru');
    }
}
