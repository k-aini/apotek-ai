<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiJenis extends Model
{
    use HasFactory;
    protected $table = 'ppiJenis';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
        
    ];

    protected $hidden = [];
}
