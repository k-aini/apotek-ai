<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv_bill';
    protected $table = 'CUSTOMER';
    protected $primaryKey = 'CUSID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'CUSID',
        'NAME',
        'ADDRESS1',
        'ADDRESS2',
        'POSTC',
        'TELP',
        'FAX',
        'CONTACT',
        'KELOMPOK_ID',
        'NPWP',
        'DISCREWARD',
        'LIMIT',
        'BRANCH',
        'USER',
        'UPDATE',
        'TGLREGRISTASI',
        'AKTIF',
    ];

    protected $hidden = [];

    public function kelompok()
    {
        return $this->belongsTo(KelompokCustomer::class, 'KELOMPOK_ID', 'FMKCUST_ID');
    }
}