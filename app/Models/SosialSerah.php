<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosialSerah extends Model
{
    use HasFactory;
    protected $table = 'sosial_serah';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kd_trans'
      ,'sosial_id'
      ,'sosial_nama'
      ,'jumlah'
      ,'penyerahan_by'
      ,'penyerahan_at'
      ,'penerima'
      ,'bentuk_id'
      ,'jumlah_barang'
      ,'image'
      ,'pic'
      ,'keterangan'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];
    protected $hidden = [];

    function sosial()
    {
        return $this->hasOne('App\Models\Sosial', 'id', 'sosial_id');
    }

    function bentuk()
    {
        return $this->hasOne('App\Models\SosialBentuk', 'id', 'bentuk_id');
    }
}
