<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziMenuKs extends Model
{
    use HasFactory;
    protected $table = 'GiziMenuKs';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
        ,'stat'
        ,'satuan'
        ,'hpp'
        ,'margin'
        ,'harga_jual'
        ,'created_at'
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
    ];

    protected $hidden = [];

    // public function satuan_nama()
    // {
    //     return $this->hasOne('App\Models\BarangSatuan', 'id', 'satuan_id');
    // }
}
