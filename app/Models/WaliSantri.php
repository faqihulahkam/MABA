<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $nama
 * @property string $no_hp
 * @property string|null $alamat
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'nama', 'no_hp', 'alamat'])]
class WaliSantri extends Model
{
    use HasFactory;

    protected $table = 'wali_santri';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<SantriWali, $this>
     */
    public function santriWali(): HasMany
    {
        return $this->hasMany(SantriWali::class, 'wali_santri_id');
    }

    /**
     * @return BelongsToMany<Santri, $this>
     */
    public function santri(): BelongsToMany
    {
        return $this->belongsToMany(Santri::class, 'santri_wali', 'wali_santri_id', 'santri_id')
            ->withPivot(['id', 'hubungan'])
            ->withTimestamps();
    }
}

