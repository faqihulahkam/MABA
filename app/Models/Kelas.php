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
 * @property int $tahun_ajaran_id
 * @property string $nama_kelas
 * @property string $tingkat
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['tahun_ajaran_id', 'nama_kelas', 'tingkat'])]
class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    /**
     * @return BelongsTo<TahunAjaran, $this>
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /**
     * @return HasMany<Santri, $this>
     */
    public function santri(): HasMany
    {
        return $this->hasMany(Santri::class, 'kelas_id');
    }

    /**
     * @return HasMany<JadwalPelajaran, $this>
     */
    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'kelas_id');
    }
}

