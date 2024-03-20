<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosialDetail extends Model
{
    use HasFactory;
    protected $table = 'sosial_detail';
    protected $primaryKey = 'id';
    protected $fillable = [
        'sosial_id'
      ,'sosial_nama'
      ,'unit_id'
      ,'jumlah'
      ,'diserahkan_by'
      ,'diserahkan_at'
      ,'diserahkan_by'
      ,'diserahkan_at'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }

    public function sosial()
    {
        return $this->hasOne('App\Models\Sosial', 'id', 'sosial_id');
    }
}
