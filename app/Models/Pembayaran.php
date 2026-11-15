<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $tagihan_id
 * @property int|null $verifikator_id
 * @property float $jumlah_bayar
 * @property Carbon $tanggal_bayar
 * @property string $metode
 * @property string $status
 * @property string|null $bukti_pembayaran
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['tagihan_id', 'verifikator_id', 'jumlah_bayar', 'tanggal_bayar', 'metode', 'status', 'bukti_pembayaran'])]
class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Tagihan, $this>
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }
}

