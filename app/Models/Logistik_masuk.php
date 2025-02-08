<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistik_masuk extends Model
{
    use HasFactory;
    protected $table = 'logistik_masuk';
    protected $primaryKey = 'id';
    protected $fillable = [
        'brgKode',
        'brgTanggalTerima',
        'qty',
        'qty_sisa',
        'brgSupp',
        'brgGaransi',
        'brgHarga',
        'total_harga',
        'created_by',
        'updated_by',
        'id_masuk',
        'rak_id'
    ];

    

    public function supplier()
    {
        return $this->hasOne('App\Models\Supplier', 'id', 'brgSupp');
    }

    public function inputlogistik()
    {
        return $this->hasMany('App\Models\Inputlogistik', 'brgkode', 'brgKode');
    }
    public function rak()
    {
        return $this->hasOne('App\Models\BarangRak', 'id', 'rak_id');
    }
    public function barang()
{
    return $this->hasOne('App\Models\Inputlogistik', 'brgKode', 'brgKode');
}
}
