<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tandai laporan baru sebagai menunggu hingga ditinjau oleh petugas.
        Schema::table('laporan', function (Blueprint $table) {
            $table->string('status_verifikasi')->default('menunggu');
        });
    }

    public function down(): void
    {
        // Hapus kolom verifikasi jika migrasi ini di-rollback.
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropColumn('status_verifikasi');
        });
    }
};
