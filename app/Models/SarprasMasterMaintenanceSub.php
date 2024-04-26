<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SarprasMasterMaintenanceSub extends Model
{
    use HasFactory;
    protected $table = 'SarprasMasterMaintenanceSub';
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
        return $this->hasOne('App\Models\sarprasMasterMaintenance', 'id', 'jenis_id');
    }
    
}
