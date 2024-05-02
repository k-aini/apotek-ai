<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiTindakan extends Model
{
    use HasFactory;
    protected $table = 'ppiTindakan';
    protected $primaryKey = 'id';
    protected $fillable = [
      'jenis'
      ,'nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
        
    ];

    protected $hidden = [];
}
