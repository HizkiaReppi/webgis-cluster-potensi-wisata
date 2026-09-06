<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Riwayat satu kali eksekusi K-Means beserta metrik kualitasnya.
 *
 * Tabel ini hanya menyimpan metrik dan centroid — bukan penempatan per kelurahan.
 * Penempatan tetap berada di `cluster_results` untuk run terakhir saja, agar relasi
 * `Kelurahan::clusterResult()` yang bertipe hasOne tidak menjadi ambigu.
 */
class ClusteringRun extends Model
{
    use HasFactory;

    protected $table = 'clustering_runs';

    protected $fillable = [
        'k',
        'max_iterations',
        'initialization',
        'n_init',
        'iteration_count',
        'converged',
        'wcss',
        'silhouette_score',
        'davies_bouldin_index',
        'calinski_harabasz_index',
        'centroids',
        'centroids_original_scale',
        'feature_stats',
        'potensi_mapping',
        'centroid_scores',
        'cluster_sizes',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'k' => 'integer',
            'max_iterations' => 'integer',
            'n_init' => 'integer',
            'iteration_count' => 'integer',
            'converged' => 'boolean',
            'wcss' => 'float',
            'silhouette_score' => 'float',
            'davies_bouldin_index' => 'float',
            'calinski_harabasz_index' => 'float',
            'centroids' => 'array',
            'centroids_original_scale' => 'array',
            'feature_stats' => 'array',
            'potensi_mapping' => 'array',
            'centroid_scores' => 'array',
            'cluster_sizes' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clusterResults(): HasMany
    {
        return $this->hasMany(ClusterResult::class);
    }

    /**
     * Penilaian kualitatif Silhouette Score mengikuti rentang interpretasi Kaufman & Rousseeuw.
     */
    public function getSilhouetteInterpretationAttribute(): string
    {
        return match (true) {
            $this->silhouette_score === null => 'Belum dihitung',
            $this->silhouette_score >= 0.71 => 'Struktur kuat',
            $this->silhouette_score >= 0.51 => 'Struktur cukup kuat',
            $this->silhouette_score >= 0.26 => 'Struktur lemah, perlu ditinjau',
            default => 'Tidak ada struktur berarti',
        };
    }
}
