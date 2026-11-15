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
 * @property string $tingkat
 * @property string $kategori
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nama', 'tingkat', 'kategori'])]
class JenisPelanggaran extends Model
{
    use HasFactory;

    protected $table = 'jenis_pelanggaran';

    /**
     * @return HasMany<Pelanggaran, $this>
     */
    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'jenis_pelanggaran_id');
    }
}

