<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FasilitasPendukung extends Model
{
    use HasFactory;

    protected $table = 'fasilitas_pendukungs';

    protected $fillable = [
        'kelurahan_id',
        'nama',
        'jenis',
        'latitude',
        'longitude',
        'alamat',
        'kontak',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public const JENIS_HOTEL = 'hotel';

    public const JENIS_RESTORAN = 'restoran';

    public const JENIS_CAFE = 'cafe';

    public const JENIS_GUEST_HOUSE = 'guest_house';

    public const JENIS_HOMESTAY = 'homestay';

    public static function jenisOptions(): array
    {
        return [
            self::JENIS_HOTEL => 'Hotel',
            self::JENIS_RESTORAN => 'Restoran',
            self::JENIS_CAFE => 'Cafe',
            self::JENIS_GUEST_HOUSE => 'Guest House',
            self::JENIS_HOMESTAY => 'Homestay',
        ];
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return self::jenisOptions()[$this->jenis] ?? $this->jenis;
    }

    public function getIconAttribute(): string
    {
        return match ($this->jenis) {
            self::JENIS_HOTEL => '🏨',
            self::JENIS_RESTORAN => '🍽️',
            self::JENIS_CAFE => '☕',
            self::JENIS_GUEST_HOUSE => '🏠',
            self::JENIS_HOMESTAY => '🏡',
            default => '📍',
        };
    }
}
