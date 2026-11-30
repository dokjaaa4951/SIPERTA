<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('peran')->default('warga');          // warga / petugas
            $t->unsignedBigInteger('spbu_id')->nullable();  // khusus petugas
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['peran', 'spbu_id']);
        });
    }
};
