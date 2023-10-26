<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Prosesdicom extends Model
{
    use HasFactory;
    protected $table = 'PROSESDICOM';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_trans',
        'id_pasien',
        'namapasien',
        'tgl_masuk',
        'filedicom',
        'filejpeg',
        'token',

        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    protected $hidden = [];
}
