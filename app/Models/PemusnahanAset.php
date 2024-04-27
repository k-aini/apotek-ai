<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemusnahanAset extends Model
{
    use HasFactory;
    protected $table = 'PemusnahanAset';
    protected $primaryKey = 'musId';
    protected $fillable = [
        'musNoMusnah',
        'musBrgId',
        'musBrgKode',
        'musBrgNama',
        'musTglMusnah',
        'musKeterangan',

        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

    protected $hidden = [];
}
