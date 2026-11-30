<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Spbu;

class SpbuController extends Controller
{
    public function index()
    {
        return Spbu::with('laporanWargaTerbaru')->orderBy('nama')->get();
    }

    public function show(Spbu $spbu)
    {
        return $spbu->load('laporanWargaTerbaru');
    }
}
