<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provinsi_id')->constrained('provinsis')->cascadeOnDelete();
            $table->foreignId('benih_id')->constrained('benihs')->cascadeOnDelete();
            $table->enum('kelas_benih', ['FS', 'SS']);
            $table->year('tahun');
            $table->decimal('target_produksi', 12, 2)->default(0); // Target Panen (Ton)
            $table->decimal('target_stok', 12, 2)->default(0);     // Target Stok Benih (Ton)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Mencegah duplikasi target pada provinsi, varietas, kelas, dan tahun yang sama
            $table->unique(['provinsi_id', 'benih_id', 'kelas_benih', 'tahun'], 'unique_target_wilayah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_stoks');
    }
};