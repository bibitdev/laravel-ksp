<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Angsuran extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'pinjaman_id',
        'anggota_id',
        'ke_angsuran',
        'jumlah_angsuran',
        'jumlah_pokok',
        'jumlah_bunga',
        'denda',
        'tanggal_angsuran',
        'tanggal_jatuh_tempo',
        'status',
        'keterangan',
        'dicatat_oleh',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_angsuran'    => 'decimal:2',
            'jumlah_pokok'       => 'decimal:2',
            'jumlah_bunga'       => 'decimal:2',
            'denda'              => 'decimal:2',
            'tanggal_angsuran'   => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class);
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
