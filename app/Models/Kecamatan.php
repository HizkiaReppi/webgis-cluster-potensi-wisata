<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kecamatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'latitude',
        'longitude',
        'polygon_geojson',
    ];

    protected function casts(): array
    {
        return [
            'polygon_geojson' => 'array',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Kecamatan $kecamatan) {
            if (empty($kecamatan->slug)) {
                $kecamatan->slug = Str::slug($kecamatan->nama);
            }
        });
    }

    public function kelurahans(): HasMany
    {
        return $this->hasMany(Kelurahan::class);
    }

    public function getKelurahanCountAttribute(): int
    {
        return $this->kelurahans()->count();
    }
}
