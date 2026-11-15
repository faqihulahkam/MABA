<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $aktivitas
 * @property string|null $tabel
 * @property Carbon|null $created_at
 */
#[Fillable(['user_id', 'aktivitas', 'tabel'])]
class AuditLog extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $table = 'audit_logs';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

