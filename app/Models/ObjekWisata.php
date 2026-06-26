<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjekWisata extends Model
{
    use HasFactory;

    protected $table = 'objek_wisatas';

    protected $fillable = [
        'kelurahan_id',
        'nama',
        'kategori',
        'latitude',
        'longitude',
        'deskripsi',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public const KATEGORI_ALAM = 'alam';

    public const KATEGORI_BUDAYA = 'budaya';

    public const KATEGORI_BUATAN = 'buatan';

    public const KATEGORI_RELIGIOUS = 'religious';

    public static function kategoriOptions(): array
    {
        return [
            self::KATEGORI_ALAM => 'Wisata Alam',
            self::KATEGORI_BUDAYA => 'Wisata Budaya',
            self::KATEGORI_BUATAN => 'Wisata Buatan',
            self::KATEGORI_RELIGIOUS => 'Wisata Religious',
        ];
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::kategoriOptions()[$this->kategori] ?? $this->kategori;
    }
}
