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
 * @property int $kelas_id
 * @property int $ustaz_id
 * @property int $mata_pelajaran_id
 * @property string $hari
 * @property string $jam_mulai
 * @property string $jam_selesai
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['kelas_id', 'ustaz_id', 'mata_pelajaran_id', 'hari', 'jam_mulai', 'jam_selesai'])]
class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran';

    /**
     * @return BelongsTo<Kelas, $this>
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * @return BelongsTo<Ustaz, $this>
     */
    public function ustaz(): BelongsTo
    {
        return $this->belongsTo(Ustaz::class);
    }

    /**
     * @return BelongsTo<MataPelajaran, $this>
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    /**
     * @return HasMany<Nilai, $this>
     */
    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'jadwal_pelajaran_id');
    }
}

