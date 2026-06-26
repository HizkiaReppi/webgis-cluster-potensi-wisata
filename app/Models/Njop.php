<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Njop extends Model
{
    use HasFactory;

    protected $table = 'njops';

    protected $fillable = [
        'kelurahan_id',
        'zona',
        'nir',
    ];

    protected function casts(): array
    {
        return [
            'nir' => 'integer',
        ];
    }

    public const ZONA_KOMERSIAL = 'Komersial';

    public const ZONA_RESIDENTIAL = 'Residential';

    public const ZONA_INDUSTRI = 'Industri';

    public static function zonaOptions(): array
    {
        return [
            self::ZONA_KOMERSIAL => 'Komersial',
            self::ZONA_RESIDENTIAL => 'Residential',
            self::ZONA_INDUSTRI => 'Industri',
        ];
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class);
    }

    public function getFormattedNirAttribute(): string
    {
        return 'Rp '.number_format($this->nir, 0, ',', '.');
    }
}
