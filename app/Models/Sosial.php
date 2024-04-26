<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sosial extends Model
{
    use HasFactory;
    protected $table = 'sosial';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
      ,'aktif'
      ,'pic'
      ,'image'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];
}
