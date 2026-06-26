<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aksesibilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelurahan_id')->constrained('kelurahans')->cascadeOnDelete();
            $table->decimal('panjang_jalan_km', 10, 2)->default(0);
            $table->enum('kondisi', ['baik', 'sedang', 'rusak'])->default('baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('kelurahan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aksesibilitas');
    }
};
