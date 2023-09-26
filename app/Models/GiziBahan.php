<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziBahan extends Model
{
    use HasFactory;
    protected $table = 'gizibahan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode',
        'nama',
        'stat',
        'created_by', 
        'updated_by'
    ];

    protected $hidden = [];
}
