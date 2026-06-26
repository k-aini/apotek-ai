<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HiasanPemberian extends Model
{
    protected $table = 'hiasan_pemberian';
    protected $fillable = [
        'no_transaksi',
        'kd_pasien',
        'nama_pasien',
        'kd_kamar',
        'nama_kamar',
        'penjamin',
        'barang_id',
        'barang_kode',
        'barang_nama',
        'tgl_pemberian',
        'user_id',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barang()
    {
        return $this->belongsTo(Inputlogistik::class, 'barang_id', 'brgId');
    }
}
