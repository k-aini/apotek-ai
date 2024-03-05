<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItTroubleFaktor extends Model
{
    use HasFactory;
    protected $table = 'itTrouble_faktor';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
      ,'aktif'
      ,'created_at'
      ,'created_by'
      ,'updated_at'
      ,'updated_by'
    ];

    protected $hidden = [];
}
