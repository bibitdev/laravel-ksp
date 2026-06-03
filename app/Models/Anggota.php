<?php

namespace App\Models;

use App\Traits\HasNomorGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasNomorGenerator;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nomor_anggota',
        'nik',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'telepon',
        'pekerjaan',
        'foto',
        'tanggal_bergabung',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir'    => 'date',
            'tanggal_bergabung' => 'date',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function simpanans(): HasMany
    {
        return $this->hasMany(Simpanan::class);
    }

    public function pinjamans(): HasMany
    {
        return $this->hasMany(Pinjaman::class);
    }

    public function angsurans(): HasMany
    {
        return $this->hasMany(Angsuran::class);
    }
}
