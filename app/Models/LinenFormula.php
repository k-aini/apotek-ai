<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenFormula extends Model
{
    use HasFactory;
    protected $table = 'linenFormula';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode'
      ,'formula_nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];
}
