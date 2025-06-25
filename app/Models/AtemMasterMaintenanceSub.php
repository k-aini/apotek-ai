<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtemMasterMaintenanceSub extends Model
{
    use HasFactory;
    protected $table = 'AtemMasterMaintenanceSub';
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
        return $this->hasOne('App\Models\AtemMasterMaintenance', 'id', 'jenis_id');
    }
    
}
