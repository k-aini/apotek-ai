<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ERMRAD_TRANSFER extends Model
{
    use HasFactory;
    protected $table = 'ERMRAD_TRANSFER';
    public $timestamps = false;
    protected $fillable = [
        'RADTRF_NOTRANSPOLI',
        'RADTRF_NOTRANSRAD',
        'RADTRF_USER',
        'RADTRF_TGLTF',
        'RADTRF_IDCLOSE',
    ];
    
    // protected $connection = 'sqlsrv';
    protected $connection = 'sqlsrv_bill';
    protected $hidden = [];
}
