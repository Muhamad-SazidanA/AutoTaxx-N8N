<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakturOutItem extends Model
{
    use HasFactory;

    protected $table = 'faktur_out_items';

    protected $fillable = [
        'faktur_out_id',
        'coretax_item_id',
        'id_pk_header',
        'brg_jasa',
        'kd_brg_jasa',
        'nama_brg_jasa',
        'satuan_brg_jasa',
        'harga_satuan',
        'jml_brg_jasa',
        'total_harga',
        'diskon',
        'cek_dpp_lain',
        'dpp',
        'dpp_lain',
        'tarif_ppn',
        'ppn',
        'tarif_ppnbm',
        'ppnbm',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'jml_brg_jasa' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'diskon' => 'decimal:2',
        'cek_dpp_lain' => 'boolean',
        'dpp' => 'decimal:2',
        'dpp_lain' => 'decimal:2',
        'tarif_ppn' => 'decimal:2',
        'ppn' => 'decimal:2',
        'tarif_ppnbm' => 'decimal:2',
        'ppnbm' => 'decimal:2',
    ];

    /**
     * Relasi ke faktur keluaran
     */
    public function fakturOut()
    {
        return $this->belongsTo(FakturOut::class, 'faktur_out_id');
    }
}
