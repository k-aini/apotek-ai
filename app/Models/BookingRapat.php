<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingRapat extends Model
{
    use HasFactory;
    protected $table = 'booking_rapat';
    protected $primaryKey = 'id';
    protected $fillable = [
       'tgl'
      ,'jam_mulai'
      ,'jam_selesai'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
      ,'approval_at'
      ,'approval_by'
      ,'approval'
      ,'id_ruangan'
      ,'id_booking'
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
    function rapat()
    {
        return $this->hasOne('App\Models\Rapat', 'id_booking', 'id_booking');
    }
}
