<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Spbu;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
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
}
