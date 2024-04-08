<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CekPerangkat extends Model
{
    use HasFactory;
    protected $table = 'itCekPerangkat';
    protected $primaryKey = 'id';
    protected $fillable = [
      'jenis_id'
      ,'nama'
      ,'status'
      ,'created_at'
      ,'updated_at'
      ,'user_input'
      ,'user_update'
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\JenisCek', 'id', 'barang_jenis_id');
    }
    
}
