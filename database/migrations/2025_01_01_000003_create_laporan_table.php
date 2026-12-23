<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Simpan status yang dilaporkan beserta relasi pelapor dan SPBU asalnya.
        Schema::create('laporan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('spbu_id')->constrained('spbu')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->enum('status', ['tersedia', 'menipis', 'habis']);
            $t->string('sumber'); // warga / petugas
            $t->timestamps();
        });
    }
    // Hapus tabel laporan saat migrasi dibatalkan.
    public function down(): void { Schema::dropIfExists('laporan'); }
};
