<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClusterResult extends Model
{
    use HasFactory;

    protected $table = 'cluster_results';

    protected $fillable = [
        'kelurahan_id',
        'cluster_number',
        'cluster_sum',
        'potensi',
        'njop_normalized',
        'njop_raw',
        'wisata_count',
        'fasilitas_count',
        'panjang_jalan_raw',
        'wisata_count_normalized',
        'fasilitas_count_normalized',
        'panjang_jalan_normalized',
        'iteration_count',
        'converged_at',
    ];

    protected function casts(): array
    {
        return [
            'cluster_number' => 'integer',
            'cluster_sum' => 'decimal:4',
            'njop_normalized' => 'decimal:4',
            'njop_raw' => 'decimal:2',
            'fasilitas_count' => 'integer',
            'fasilitas_count_normalized' => 'decimal:4',
            'panjang_jalan_raw' => 'decimal:2',
            'panjang_jalan_normalized' => 'decimal:4',
            'iteration_count' => 'integer',
            'converged_at' => 'datetime',
        ];
    }

    public const POTENSI_TINGGI = 'tinggi';

    public const POTENSI_SEDANG = 'sedang';

    public const POTENSI_RENDAH = 'rendah';

    public static function potensiOptions(): array
    {
        return [
            self::POTENSI_TINGGI => 'Tinggi',
            self::POTENSI_SEDANG => 'Sedang',
            self::POTENSI_RENDAH => 'Rendah',
        ];
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class);
    }

    public function getPotensiLabelAttribute(): string
    {
        return self::potensiOptions()[$this->potensi] ?? $this->potensi;
    }

    public function getClusterColorAttribute(): string
    {
        return match ($this->potensi) {
            self::POTENSI_TINGGI => '#ef4444', // merah
            self::POTENSI_SEDANG => '#eab308', // kuning
            self::POTENSI_RENDAH => '#22c55e', // hijau
            default => '#6b7280', // gray
        };
    }
}
