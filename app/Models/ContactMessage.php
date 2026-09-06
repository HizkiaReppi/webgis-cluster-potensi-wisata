<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $table = 'contact_messages';

    protected $fillable = [
        'nama',
        'email',
        'subjek',
        'pesan',
        'ip_address',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public const SUBJEK_INFORMASI = 'informasi';

    public const SUBJEK_KERJASAMA = 'kerjasama';

    public const SUBJEK_TEKNIS = 'teknis';

    public const SUBJEK_LAINNYA = 'lainnya';

    /**
     * @return array<string, string>
     */
    public static function subjekOptions(): array
    {
        return [
            self::SUBJEK_INFORMASI => 'Informasi Investasi',
            self::SUBJEK_KERJASAMA => 'Kerjasama',
            self::SUBJEK_TEKNIS => 'Masalah Teknis',
            self::SUBJEK_LAINNYA => 'Lainnya',
        ];
    }

    public function getSubjekLabelAttribute(): string
    {
        return self::subjekOptions()[$this->subjek] ?? $this->subjek;
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    /**
     * @param  Builder<ContactMessage>  $query
     * @return Builder<ContactMessage>
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }
}
