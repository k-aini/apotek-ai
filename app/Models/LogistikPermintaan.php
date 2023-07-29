<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logistikPermintaan extends Model
{
    use HasFactory;
    protected $table = 'logistik_permintaan';
    protected $primaryKey = 'permintaan_id';
    protected $fillable = [
        'id',
        'permintaan_id',
        'pic',
        'keterangan',
        'tgl',
        'kUnit',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
        
    ];

    protected $hidden = [];

    
    public function permintaand()
    {
        return $this->hasOne('App\Models\logistikPermintaanD', 'permintaan_id', 'permintaan_id');
    }
}
