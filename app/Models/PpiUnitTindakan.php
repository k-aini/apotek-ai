<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiUnitTindakan extends Model
{
    use HasFactory;
    protected $table = 'ppiUnitTindakan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'unit_id'
      ,'jenis'
      ,'tindakan_id'
      ,'nama'
      ,'aktif'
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
    
    public function tindakan()
    {
        return $this->hasOne('App\Models\PpiTindakan', 'id', 'tindakan_id');
    }
}
