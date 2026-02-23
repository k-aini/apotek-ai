<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiIdoKontrol extends Model
{
    use HasFactory;
    protected $table = 'ppiIdoKontrol';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_ido',
        'kontrol', 
        'asal_data', 
        'id_trans', 
        'tanggal', 
        'keterangan',
        'demam'
        ,'luka'
        ,'pus'
        ,'darah'
        ,'bengkak'
        ,'kemerahan'
        ,'jahitan',
        'image',
        'created_at', 
        'created_by', 
        'updated_at', 
        'updated_by'

    ];

    protected $hidden = [];

    public function PpiIdo()
    {
        return $this->hasOne('App\Models\PpiIdo', 'id', 'id_ido');
    }
}
