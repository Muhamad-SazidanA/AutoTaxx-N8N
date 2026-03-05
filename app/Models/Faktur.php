<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faktur extends Model
{
    use HasFactory;

    protected $table = 'fakturs';

    protected $fillable = [
        'user_id',
        'nomor_faktur',
        'tanggal_faktur',
        'npwp_penjual',
        'npwp_pembeli',
        'nama_penjual',
        'nama_pembeli',
        'harga_jual',
        'dpp',
        'ppn',
        'ppnbm',
        'status_faktur',
        'score',
        'ocr_source',
        'mismatched_fields',
        'ocr_result',
        'pjap_result',
        'status_faktur_coretax',
        'approval_sign',
        'error_message',
        'file_path',
        'file_name',
        'file_mime',
        'file_size',
        'uploaded_by',
        'action_by_user_id',
    ];

    protected $casts = [
        'tanggal_faktur' => 'date',
        'harga_jual' => 'decimal:2',
        'dpp' => 'decimal:2',
        'ppn' => 'decimal:2',
        'ppnbm' => 'decimal:2',
        'mismatched_fields' => 'array',
        'ocr_result' => 'array',
        'pjap_result' => 'array',
        'file_size' => 'integer',
    ];

    /**
     * Relasi ke user pemilik faktur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * User yang mengunggah faktur
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * User yang melakukan aksi terakhir
     */
    public function actionBy()
    {
        return $this->belongsTo(User::class, 'action_by_user_id');
    }

    /**
     * Scope filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status_faktur', $status);
    }

    /**
     * Scope filter berdasarkan sumber OCR
     */
    public function scopeByOcrSource($query, $source)
    {
        return $query->where('ocr_source', $source);
    }

    /**
     * Warna badge status
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status_faktur) {
            'CREDITED' => 'green',
            'UNCREDITED' => 'yellow',
            'INVALID' => 'red',
            default => 'gray',
        };
    }

    /**
     * Apakah faktur valid
     */
    public function isValid()
    {
        return $this->status_faktur === 'CREDITED';
    }

    /**
     * Format score untuk tampilan
     */
    public function getFormattedScoreAttribute()
    {
        if (!$this->score) {
            return 'N/A';
        }

        return $this->score;
    }
}
