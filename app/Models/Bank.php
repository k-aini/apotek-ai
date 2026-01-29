<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;
    protected $table = 'Bank';
    protected $primaryKey = 'ID'; 
    protected $fillable = [
        'ID'
      ,'NAMA'
    ];
    protected $connection = 'sqlsrv_bill';
    protected $hidden = [];
}
