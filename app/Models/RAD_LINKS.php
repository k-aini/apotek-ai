<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RAD_LINKS extends Model
{
    use HasFactory;
    protected $table = 'RAD_LINKS';
    public $timestamps = false;
    protected $fillable = [
        'RD_NOTRANSAKSI',
        'RD_KDPASIEN',
        'RD_PX',
        'RD_PRODUKID',
        'RD_PRODUKN',
        'RD_TGLSTUD',
        'RD_LINKS',
    ];
    protected $connection = 'sqlsrv_bill';
    // protected $connection = 'sqlsrv';
    protected $hidden = [];
}
