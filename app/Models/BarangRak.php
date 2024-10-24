<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangRak extends Model
{
    use HasFactory;
    protected $table = 'barang_rak';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
        ,'keterangan'
        ,'aktif'
        ,'created_at'
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
    ];

    protected $hidden = [];
}
