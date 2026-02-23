<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasbon extends Model
{
    use HasFactory;
    protected $table = 'kasbon';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tgl_kasbon'
        ,'diberikan'
        ,'jumlah'
        ,'keperluan'
        ,'pemohon'
        ,'disetujui'
        ,'jumlah_acc'
        ,'uraian'
        ,'jumlah_kembali'
        ,'tgl_penerimaan'
        ,'bentuk_terima'
        ,'bank'
        ,'norekening'
        ,'diserahkan'
        ,'diterima'
        ,'bukati_nota'
        ,'aktif'
        ,'created_by'
        ,'created_at'
        ,'updated_by'
        ,'updated_at'
        ,'unit_app'
        ,'unit_pemohon'
        ,'tgl_kembali'
        ,'cash_kembali'
        ,'jumlah_pakai'
        ,'ket_pakai'
        ,'app_bukti'
        ,'app_bukti_by'
        ,'app_bukti_at'
        ,'alasan_tolak_bukti'
    ];
    public function unit()
    {
        return $this->hasOne('App\Models\Unit', 'id', 'unit_pemohon');
    }
}
