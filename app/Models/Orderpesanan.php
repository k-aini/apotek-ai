<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orderpesanan extends Model
{
    use HasFactory;
    protected $table = 'ORDER_PESANAN';
    protected $primaryKey = 'idPesan';
    public $timestamps = false;
    protected $fillable = [
        'kategori',
        'nomortelp',
        'namapasien',
        'nomorruang',
        'item',
        'statuspesanan',
        
        'last_updated',
        'last_by',
    ];

    protected $hidden = [];
}
