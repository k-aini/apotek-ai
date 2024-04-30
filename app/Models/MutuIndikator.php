<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutuIndikator extends Model
{
    use HasFactory;
    protected $table = 'mutuIndikator';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
      ,'jenis_id'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
        
    ];

    protected $hidden = [];
}
