<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakturOut extends Model
{
    use HasFactory;

    protected $table = 'faktur_outs';

    protected $fillable = [
        'user_id',
        'coretax_id',
        'internal_id',
        'fg_uang_muka',
        'fg_pelunasan',
        'detail_transaksi',
        'id_keterangan_tambahan',
        'keterangan_tambahan',
        'masa_pajak',
        'tahun_pajak',
        'ref_doc',
        'referensi',
        'npwp_penjual',
        'nama_toko_penjual',
        'npwp_pembeli',
        'id_lain_pembeli',
        'kd_negara_pembeli',
        'nik_pasp_pembeli',
        'nama_pembeli',
        'tku_pembeli',
        'alamat_pembeli',
        'email_pembeli',
        'jumlah_uang_muka',
        'total_dpp',
        'total_dpp_lain',
        'total_ppn',
        'total_ppnbm',
        'tempat_penandatangan',
        'nomor_faktur',
        'tanggal_faktur',
        'nomor_faktur_diganti',
        'id_faktur',
        'status_faktur',
        'approval_sign',
        'tanggal_approval',
        'kode_approval',
        'fg_pengganti',
        'cap_ket_tambahan',
        'npwp_nik_penandatangan',
        'passphrase_penandatangan',
        'coretax_user_id',
        'kanal',
        'revoke_pengganti',
        'cc_email',
        'uploaded_by',
        'action_by_user_id',
    ];

    protected $casts = [
        'tanggal_faktur' => 'datetime',
        'tanggal_approval' => 'datetime',
        'fg_uang_muka' => 'boolean',
        'fg_pelunasan' => 'boolean',
        'jumlah_uang_muka' => 'decimal:2',
        'total_dpp' => 'decimal:2',
        'total_dpp_lain' => 'decimal:2',
        'total_ppn' => 'decimal:2',
        'total_ppnbm' => 'decimal:2',
    ];

    /**
     * Relasi ke user pemilik
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * User yang mengunggah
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
     * Relasi ke item objek faktur
     */
    public function items()
    {
        return $this->hasMany(FakturOutItem::class, 'faktur_out_id');
    }

    /**
     * Scope filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status_faktur', $status);
    }

    /**
     * Warna badge status
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status_faktur) {
            'UPLOADED' => 'green',
            'DRAFT' => 'gray',
            default => 'gray',
        };
    }
}
