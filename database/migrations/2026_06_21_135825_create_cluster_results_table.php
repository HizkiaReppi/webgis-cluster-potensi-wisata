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
        Schema::create('cluster_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelurahan_id')->constrained('kelurahans')->cascadeOnDelete();
            $table->unsignedTinyInteger('cluster_number'); // 0, 1, 2
            $table->enum('potensi', ['tinggi', 'sedang', 'rendah']);
            $table->decimal('njop_normalized', 5, 4)->default(0);
            $table->decimal('wisata_count_normalized', 5, 4)->default(0);
            $table->decimal('fasilitas_count_normalized', 5, 4)->default(0);
            $table->decimal('panjang_jalan_normalized', 5, 4)->default(0);
            $table->decimal('njop_raw', 15, 2)->default(0);
            $table->unsignedInteger('wisata_count')->default(0);
            $table->unsignedInteger('fasilitas_count')->default(0);
            $table->decimal('panjang_jalan_raw', 10, 2)->default(0);
            $table->unsignedSmallInteger('iteration_count')->default(0);
            $table->timestamp('converged_at')->nullable();
            $table->timestamps();

            $table->index(['kelurahan_id']);
            $table->index(['cluster_number', 'potensi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cluster_results');
    }
};
