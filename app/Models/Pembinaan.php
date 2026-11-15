<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $pelanggaran_id
 * @property int $pembina_id
 * @property Carbon $tanggal
 * @property string $tindakan
 * @property string $hasil
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['pelanggaran_id', 'pembina_id', 'tanggal', 'tindakan', 'hasil'])]
class Pembinaan extends Model
{
    use HasFactory;

    protected $table = 'pembinaan';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Pelanggaran, $this>
     */
    public function pelanggaran(): BelongsTo
    {
        return $this->belongsTo(Pelanggaran::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function pembina(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }
}

