<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapat extends Model
{
    use HasFactory;
    protected $table = 'rapat';
    protected $primaryKey = 'id';
    protected $fillable = [
         'id_booking'
        ,'id_ruangan'
        ,'jenis_rapat'
        ,'tgl'
        ,'jam_mulai'
        ,'jam_selesai'
        ,'pic'
        ,'pembicara'
        ,'ringkasan_rapat'
        ,'keputusan'
        ,'tindak_lanjut'
        ,'created_at'
        ,'created_by'
        ,'updated_at'
        ,'updated_by'
        ,'tema'
        ,'aktif'
    ];

    protected $hidden = [];

    function jenisrapat()
    {
        return $this->hasOne('App\Models\RapatJenis', 'id', 'jenis_rapat');
    }
    function ruangrapat()
    {
        return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    }
    function booking()
    {
        return $this->hasOne('App\Models\BookingRapat', 'id_booking', 'id_booking');
    }
    function rapatpeserta()
    {
        return $this->hasOne('App\Models\RapatPeserta', 'id_booking', 'id_booking');
    }
}
