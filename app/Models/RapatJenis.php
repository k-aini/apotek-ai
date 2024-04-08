<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapatJenis extends Model
{
    use HasFactory;
    protected $table = 'rapat_jenis';
    protected $primaryKey = 'id';
    protected $fillable = [
       'nama'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];
}
