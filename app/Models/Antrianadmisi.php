<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrianadmisi extends Model
{
    use HasFactory;
    protected $table = 'antrianadmisi';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tanggal',
        'loket1',
        'loket2',
        'loket3',
        'loket4',
        'loket5',
        'loket6',
        'loket7',
        'loket8',

        'created_at',
        'created_by',

        'updated_at',
        'updated_by',
    ];

    protected $hidden = [];
}
