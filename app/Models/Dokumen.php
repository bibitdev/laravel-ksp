<?php

namespace App\Models;

use App\Traits\HasDocumentUpload;
use App\Traits\HasNomorGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    use HasDocumentUpload, HasNomorGenerator;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nomor_dokumen',
        'anggota_id',
        'kategori_dokumen_id',
        'nama_dokumen',
        'deskripsi',
        'file_path',
        'ukuran_file',
        'tipe_file',
        'tanggal_upload',
        'uploaded_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_upload' => 'date',
            'ukuran_file'    => 'integer',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function kategoriDokumen(): BelongsTo
    {
        return $this->belongsTo(KategoriDokumen::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
