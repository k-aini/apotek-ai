<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosialBentuk extends Model
{
    use HasFactory;
    protected $table = 'sosial_bentuk';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'aktif',
        'created_by',
        'updated_by'

    ];
}
