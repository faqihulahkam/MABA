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
 * @property string $nomor_pendaftaran
 * @property string $nama_calon
 * @property string $alamat
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['tahun_ajaran_id', 'nomor_pendaftaran', 'nama_calon', 'alamat', 'status'])]
class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    /**
     * @return BelongsTo<TahunAjaran, $this>
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /**
     * @return HasMany<SeleksiPendaftaran, $this>
     */
    public function seleksi(): HasMany
    {
        return $this->hasMany(SeleksiPendaftaran::class, 'pendaftaran_id');
    }

    /**
     * @return HasMany<DokumenPendaftaran, $this>
     */
    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPendaftaran::class, 'pendaftaran_id');
    }
}

