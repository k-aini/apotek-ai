<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokCustomer extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv_bill';
    protected $table = 'KELOMPOKCUSTOMER';
    protected $primaryKey = 'FMKCUST_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'FMKCUST_ID',
        'FMKCUSTN',
        'FMKJENIS_TARIP',
        'FMKTARIP_OBAT',
        'FMKMESSAGE',
        'FMKAKTIF',
        'FMKJATUHTEMPO',
    ];

    protected $hidden = [];

    public function customers()
    {
        return $this->hasMany(Customer::class, 'KELOMPOK_ID', 'FMKCUST_ID');
    }
}