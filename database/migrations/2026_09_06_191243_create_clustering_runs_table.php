<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clustering_runs', function (Blueprint $table) {
            $table->id();

            // Parameter yang dipakai saat menjalankan algoritma
            $table->unsignedTinyInteger('k');
            $table->unsignedSmallInteger('max_iterations');
            $table->string('initialization', 20);
            $table->unsignedTinyInteger('n_init')->default(1);

            // Hasil proses
            $table->unsignedSmallInteger('iteration_count');
            $table->boolean('converged')->default(false);

            // Metrik kualitas klaster
            $table->decimal('wcss', 18, 6)->nullable();
            $table->decimal('silhouette_score', 9, 6)->nullable();
            $table->decimal('davies_bouldin_index', 12, 6)->nullable();
            $table->decimal('calinski_harabasz_index', 15, 6)->nullable();

            // Rincian model: centroid, statistik normalisasi, pemetaan label, sebaran anggota
            $table->json('centroids')->nullable();
            $table->json('centroids_original_scale')->nullable();
            $table->json('feature_stats')->nullable();
            $table->json('potensi_mapping')->nullable();
            $table->json('centroid_scores')->nullable();
            $table->json('cluster_sizes')->nullable();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index('created_at');
        });

        Schema::table('cluster_results', function (Blueprint $table) {
            $table->foreignId('clustering_run_id')
                ->nullable()
                ->after('kelurahan_id')
                ->constrained('clustering_runs')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cluster_results', function (Blueprint $table) {
            $table->dropForeign(['clustering_run_id']);
            $table->dropColumn('clustering_run_id');
        });

        Schema::dropIfExists('clustering_runs');
    }
};
