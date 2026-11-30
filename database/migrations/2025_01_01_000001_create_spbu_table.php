<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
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
    public function down(): void { Schema::dropIfExists('spbu'); }
};
