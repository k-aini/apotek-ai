<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenMesin extends Model
{
    use HasFactory;
    protected $table = 'linenMesin';
    protected $primaryKey = 'id';
    protected $fillable = [
        'mesin_kode'
      ,'mesin_nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];
}
