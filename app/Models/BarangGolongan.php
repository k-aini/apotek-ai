<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangGolongan extends Model
{
    use HasFactory;
    protected $table = 'barang_golongan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
    ];

    protected $hidden = [];
}
