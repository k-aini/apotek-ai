<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ERM_RADIOLOGY_IMAGE extends Model
{
    use HasFactory;
    protected $table = 'ERM_RADIOLOGY_IMAGE';
    protected $primaryKey = 'idImage';
    protected $fillable = [
        'idRadHead',
        'source',
        
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    protected $hidden = [];
}
