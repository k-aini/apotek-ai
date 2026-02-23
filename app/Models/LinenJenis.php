<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenJenis extends Model
{
    use HasFactory;
    protected $table = 'linenJenis';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode'
      ,'jenis_nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];
}
