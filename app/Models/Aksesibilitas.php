<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aksesibilitas extends Model
{
    use HasFactory;

    protected $table = 'aksesibilitas';

    protected $fillable = [
        'kelurahan_id',
        'panjang_jalan_km',
        'kondisi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'panjang_jalan_km' => 'decimal:2',
        ];
    }

    public const KONDISI_BAIK = 'baik';

    public const KONDISI_SEDANG = 'sedang';

    public const KONDISI_RUSAK = 'rusak';

    public static function kondisiOptions(): array
    {
        return [
            self::KONDISI_BAIK => 'Baik',
            self::KONDISI_SEDANG => 'Sedang',
            self::KONDISI_RUSAK => 'Rusak',
        ];
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class);
    }

    public function getKondisiLabelAttribute(): string
    {
        return self::kondisiOptions()[$this->kondisi] ?? $this->kondisi;
    }
}
