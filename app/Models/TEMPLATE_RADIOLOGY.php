<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TEMPLATE_RADIOLOGY extends Model
{
    use HasFactory;
    protected $table = 'TEMPLATE_RADIOLOGY';
    protected $primaryKey = 'idTemp';
    protected $fillable = [
        'idTemp',
        'kdKlass',
        'kdProduk',
        'nmProduk',
        'template',
         
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    protected $hidden = [];
}
