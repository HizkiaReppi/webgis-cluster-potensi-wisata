<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Kelurahan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kecamatan_id',
        'nama',
        'slug',
        'polygon_geojson',
        'latitude',
        'longitude',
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

        static::creating(function (Kelurahan $kelurahan) {
            if (empty($kelurahan->slug)) {
                $kelurahan->slug = Str::slug($kelurahan->nama);
            }
        });
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function objekWisatas(): HasMany
    {
        return $this->hasMany(ObjekWisata::class);
    }

    public function njops(): HasMany
    {
        return $this->hasMany(Njop::class);
    }

    public function fasilitasPendukungs(): HasMany
    {
        return $this->hasMany(FasilitasPendukung::class);
    }

    public function aksesibilitas(): HasOne
    {
        return $this->hasOne(Aksesibilitas::class);
    }

    public function clusterResult(): HasOne
    {
        return $this->hasOne(ClusterResult::class);
    }

    public function getObjekWisataCountAttribute(): int
    {
        return $this->objekWisatas()->count();
    }

    public function getFasilitasCountAttribute(): int
    {
        return $this->fasilitasPendukungs()->count();
    }

    public function getAverageNjopAttribute(): float
    {
        return $this->njops()->avg('nir') ?? 0;
    }
}
