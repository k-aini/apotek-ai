<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosialDetailSaldo extends Model
{
    use HasFactory;
    protected $table = 'sosial_detail_saldo';
    protected $primaryKey = 'id';
    protected $fillable = [
        'pendapatan'
      ,'pengeluaran'
      ,'ket'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
      ,'tanggal'
    ];
}
