<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $judul
 * @property string $isi
 * @property string $status
 * @property Carbon $tanggal_publikasi
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'judul', 'isi', 'status', 'tanggal_publikasi'])]
class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Galeri, $this>
     */
    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class, 'berita_id');
    }
}

