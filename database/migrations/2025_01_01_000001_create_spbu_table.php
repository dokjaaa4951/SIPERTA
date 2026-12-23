<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Buat tabel lokasi SPBU beserta koordinat dan status ketersediaan awal.
        Schema::create('spbu', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('alamat');
            $t->decimal('lat', 10, 7);
            $t->decimal('lng', 10, 7);
            $t->enum('status', ['tersedia', 'menipis', 'habis'])->default('tersedia');
            $t->timestamps();
        });
    }
    // Hapus tabel ini saat migrasi dibatalkan.
    public function down(): void { Schema::dropIfExists('spbu'); }
};
