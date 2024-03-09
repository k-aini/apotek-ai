<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziPermintaanKs extends Model
{
    use HasFactory;
    protected $table = 'GiziPermintaanKs';
    protected $primaryKey = 'id';
    protected $fillable = [
        'transaksi_id'
      ,'menu'
      ,'menu_id'
      ,'qty'
      ,'qty_acc'
      ,'keterangan'
      ,'alasan_tolak'
      ,'aktif'
      ,'tanggal'
      ,'harga'
      ,'total_harga'
      ,'status'
      ,'approve_by'
      ,'approve_at'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    
}
