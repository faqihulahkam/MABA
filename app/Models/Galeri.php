<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $berita_id
 * @property string|null $judul
 * @property string $file_path
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['berita_id', 'judul', 'file_path'])]
class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';

    /**
     * @return BelongsTo<Berita, $this>
     */
    public function berita(): BelongsTo
    {
        return $this->belongsTo(Berita::class);
    }
}

