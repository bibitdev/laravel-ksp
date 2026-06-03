<?php

namespace App\Models;

use App\Traits\HasDocumentUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jaminan extends Model
{
    use HasDocumentUpload;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'pinjaman_id',
        'jenis_jaminan',
        'nama_jaminan',
        'nilai_taksir',
        'file_path',
        'keterangan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nilai_taksir' => 'decimal:2',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class);
    }
}
