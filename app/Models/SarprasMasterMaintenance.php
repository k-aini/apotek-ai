<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SarprasMasterMaintenance extends Model
{
    use HasFactory;
    protected $table = 'sarprasMasterMaintenance';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
      ,'created_at'
      ,'updated_at'
      ,'user_input'
      ,'user_update'
    ];
}
