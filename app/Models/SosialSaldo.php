<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosialSaldo extends Model
{
    use HasFactory;
    protected $table = 'sosial_saldo';
    protected $primaryKey = 'id';
    protected $fillable = [
        'saldo'
      ,'created_at'
      ,'updated_at'
      ,'updated_by'
    ];
}
