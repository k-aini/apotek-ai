<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listpeserta extends Model
{
    use HasFactory;
    protected $table = 'listpesertarapat';
    protected $primaryKey = 'lpId';
    protected $fillable = [
        'lpRapId',
        'lpPegId',
        'lpPegNama',
        'lpPegTelepon',

        'created_by',
        'updated_by',
        
    ];

    protected $hidden = [];
}
