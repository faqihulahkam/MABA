<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama_kamar
 * @property int $kapasitas
 * @property int $digunakan
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nama_kamar', 'kapasitas', 'digunakan'])]
class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'digunakan' => 'integer',
        ];
    }

    /**
     * @return HasMany<SantriKamar, $this>
     */
    public function santriKamar(): HasMany
    {
        return $this->hasMany(SantriKamar::class, 'kamar_id');
    }

    /**
     * @return BelongsToMany<Santri, $this>
     */
    public function penghuni(): BelongsToMany
    {
        return $this->belongsToMany(Santri::class, 'santri_kamar', 'kamar_id', 'santri_id')
            ->withPivot(['id', 'tanggal_masuk', 'tanggal_keluar'])
            ->withTimestamps();
    }
}

