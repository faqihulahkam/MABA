<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $santri_id
 * @property int $wali_santri_id
 * @property string $hubungan
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['santri_id', 'wali_santri_id', 'hubungan'])]
class SantriWali extends Model
{
    use HasFactory;

    protected $table = 'santri_wali';

    /**
     * @return BelongsTo<Santri, $this>
     */
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    /**
     * @return BelongsTo<WaliSantri, $this>
     */
    public function waliSantri(): BelongsTo
    {
        return $this->belongsTo(WaliSantri::class, 'wali_santri_id');
    }
}

