<?php

namespace App\Models;

use App\Traits\HasNomorGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pinjaman extends Model
{
    use HasNomorGenerator;

    /**
     * Nama tabel secara eksplisit karena Laravel salah men-pluralize
     * Pinjaman → pinjamen (bukan pinjamans).
     */
    protected $table = 'pinjamans';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nomor_pinjaman',
        'anggota_id',
        'jumlah_pinjaman',
        'bunga_persen',
        'tenor_bulan',
        'angsuran_per_bulan',
        'tanggal_pengajuan',
        'tanggal_disetujui',
        'tanggal_jatuh_tempo',
        'status',
        'tujuan_pinjaman',
        'keterangan',
        'diproses_oleh',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_pinjaman'    => 'decimal:2',
            'bunga_persen'       => 'decimal:2',
            'angsuran_per_bulan' => 'decimal:2',
            'tanggal_pengajuan'  => 'date',
            'tanggal_disetujui'  => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function jaminan(): HasOne
    {
        return $this->hasOne(Jaminan::class);
    }

    public function angsurans(): HasMany
    {
        return $this->hasMany(Angsuran::class);
    }

    public function diproses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
