<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        // Validasi data akun sebelum disimpan agar email unik dan kata sandi memenuhi syarat.
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        $user = User::create($data); // peran otomatis "warga"
        // Sanctum membuat token untuk dipakai klien pada permintaan API berikutnya.
        return response()->json(['token' => $user->createToken('hp')->plainTextToken, 'user' => $user], 201);
    }

    public function login(Request $r)
    {
        // Cari akun berdasarkan email, lalu cocokkan kata sandi dengan hash yang tersimpan.
        $r->validate(['email' => 'required|email', 'password' => 'required']);
        $user = User::where('email', $r->email)->first();
        if (!$user || !Hash::check($r->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }
        // Jika kredensial benar, kembalikan token autentikasi dan data pengguna.
        return response()->json(['token' => $user->createToken('hp')->plainTextToken, 'user' => $user]);
    }

    public function logout(Request $r)
    {
        // Hapus token aktif saja agar token lain milik pengguna tidak ikut terpengaruh.
        $r->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Berhasil keluar.']);
    }
}
