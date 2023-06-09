<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listbaranglogistik extends Model
{
    use HasFactory;
    protected $table = 'listbaranglogistik';
    protected $primaryKey = 'lbId';
    protected $fillable = [
        'lbBrgKode',
        'lbBrgKodeMutasi',
        'lbBrgNama',

        'lbUnit',
        'lbUnitNama',
        'lbQr',

        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgKode', 'lbBrgKode');
    }
}
