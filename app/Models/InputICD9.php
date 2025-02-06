<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputICD9 extends Model
{
    use HasFactory;
    protected $table = 'MR_ICD9';
    public $timestamps = false;
    protected $fillable = [
        'FMI9KODE',
        'FMI9KETERANGAN',
        'FMI9TARIPJAMKESMAS',
        'FMI9KELOMPOK',
    ];
    protected $connection = 'sqlsrv_bill';
    // protected $connection = 'sqlsrv';
    protected $hidden = [];
}
