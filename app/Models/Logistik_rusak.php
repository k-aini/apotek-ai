<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistik_rusak extends Model
{
    use HasFactory;
    protected $table = 'logistik_rusak';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'idMutasi',
        'brgKode',
        'qty',
        'unitAwal',
        'unitTujuan',
        'tgl_mutasi',
        'approval',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'brgHarga',
        'aktif'
    
    ];

    protected $hidden = [];

    
}
