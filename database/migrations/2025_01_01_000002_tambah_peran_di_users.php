<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tambahkan peran untuk membedakan warga dan petugas yang terhubung ke SPBU.
        Schema::table('users', function (Blueprint $t) {
            $t->string('peran')->default('warga');          // warga / petugas
            $t->unsignedBigInteger('spbu_id')->nullable();  // khusus petugas
        });
    }
    // Kembalikan struktur users dengan menghapus kolom yang ditambahkan migrasi ini.
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['peran', 'spbu_id']);
        });
    }
};
