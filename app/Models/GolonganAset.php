<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GolonganAset extends Model
{
    use HasFactory;
    protected $table = 'golonganaset';
    protected $primaryKey = 'golId';
    protected $fillable = [
        'golNama',

        'golKatId',
    ];

    protected $hidden = [];
}
