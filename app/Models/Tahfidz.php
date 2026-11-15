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
 * @property int $ustaz_id
 * @property int $surah_id
 * @property int $ayat_mulai
 * @property int $ayat_selesai
 * @property Carbon $tanggal
 * @property string $status
 * @property string|null $catatan
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['santri_id', 'ustaz_id', 'surah_id', 'ayat_mulai', 'ayat_selesai', 'tanggal', 'status', 'catatan'])]
class Tahfidz extends Model
{
    use HasFactory;

    protected $table = 'tahfidz';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'ayat_mulai' => 'integer',
            'ayat_selesai' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Santri, $this>
     */
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    /**
     * @return BelongsTo<Ustaz, $this>
     */
    public function ustaz(): BelongsTo
    {
        return $this->belongsTo(Ustaz::class);
    }

    /**
     * @return BelongsTo<Surah, $this>
     */
    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }
}

