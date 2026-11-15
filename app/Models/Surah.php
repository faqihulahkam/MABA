<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $referensi
 * @property int|null $jumlah_ayat
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nama', 'referensi', 'jumlah_ayat'])]
class Surah extends Model
{
    use HasFactory;

    protected $table = 'surah';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_ayat' => 'integer',
        ];
    }

    /**
     * @return HasMany<Tahfidz, $this>
     */
    public function tahfidz(): HasMany
    {
        return $this->hasMany(Tahfidz::class, 'surah_id');
    }
}

