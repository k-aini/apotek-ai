<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TTD_LAB extends Model
{
    use HasFactory;
    protected $table = 'TTD_LAB';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'ran_id',
        'QR',
        'ttd',
    ];

    protected $hidden = [];
}
