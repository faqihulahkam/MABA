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
 * @property int|null $kelas_id
 * @property int|null $tahun_ajaran_id
 * @property string $nis
 * @property string $nama
 * @property Carbon $tanggal_lahir
 * @property string $alamat
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'kelas_id', 'tahun_ajaran_id', 'nis', 'nama', 'tanggal_lahir', 'alamat', 'status'])]
class Santri extends Model
{
    use HasFactory;

    protected $table = 'santri';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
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
     * @return BelongsTo<Kelas, $this>
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * @return BelongsTo<TahunAjaran, $this>
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * @return HasMany<SantriWali, $this>
     */
    public function santriWali(): HasMany
    {
        return $this->hasMany(SantriWali::class, 'santri_id');
    }

    /**
     * @return BelongsToMany<WaliSantri, $this>
     */
    public function wali(): BelongsToMany
    {
        return $this->belongsToMany(WaliSantri::class, 'santri_wali', 'santri_id', 'wali_santri_id')
            ->withPivot(['id', 'hubungan'])
            ->withTimestamps();
    }

    /**
     * @return HasMany<SantriKamar, $this>
     */
    public function santriKamar(): HasMany
    {
        return $this->hasMany(SantriKamar::class, 'santri_id');
    }

    /**
     * @return BelongsToMany<Kamar, $this>
     */
    public function kamar(): BelongsToMany
    {
        return $this->belongsToMany(Kamar::class, 'santri_kamar', 'santri_id', 'kamar_id')
            ->withPivot(['id', 'tanggal_masuk', 'tanggal_keluar'])
            ->withTimestamps();
    }

    /**
     * @return HasMany<Tahfidz, $this>
     */
    public function tahfidz(): HasMany
    {
        return $this->hasMany(Tahfidz::class, 'santri_id');
    }

    /**
     * @return HasMany<Absensi, $this>
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'santri_id');
    }

    /**
     * @return HasMany<Nilai, $this>
     */
    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'santri_id');
    }

    /**
     * @return HasMany<Tagihan, $this>
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'santri_id');
    }

    /**
     * @return HasMany<Pelanggaran, $this>
     */
    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'santri_id');
    }
}


