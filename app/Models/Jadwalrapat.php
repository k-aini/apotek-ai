<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwalrapat extends Model
{
    use HasFactory;
    protected $table = 'jadwalrapat';
    protected $primaryKey = 'rapId';
    protected $fillable = [
        'rapJenisId',
        'rapPimpinId',
        'rapPimpinNama',
        'rapTema',
        'rapTanggal',
        'rapJamAwal',
        'rapJamAkhir',
        'rapKodeBooking',

        'created_by',
        'updated_by',
        
    ];

    protected $hidden = [];

    public function listpeserta()
    {
        return $this->hasMany('App\Models\Listpeserta', 'lpRapId', 'rapId');
    }

    // public function jenisrapat()
    // {
    //     return $this->hasOne('App\Models\Jenisrapat', 'lpRapId', 'rapId');
    // }
}
