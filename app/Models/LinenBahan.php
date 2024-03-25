<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenBahan extends Model
{
    use HasFactory;
    protected $table = 'linenBahan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode'
      ,'bahan_nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];
}
