<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ERMRADMINTA extends Model
{
    use HasFactory;
    protected $table = 'ERMRADMINTA';
    public $timestamps = false;
    protected $fillable = [
        'nourut',
        'tanggal',
        'notrans',
        'norm',
        'kddokter',
        'koded',
        'hasildiemail',
        'alamatemail',
        'status',
        'statuspulang',
        'rad',
        'kdruang',
        'notif',
        'token',
        'ttd',
        'stspas',
        'stscito',
        'note_khusus',
        'nosep',
        'kirim',
        'novalidasi',
        'kduserminta',
        'STSSELESAI',
        'IDCLOSE_REQ',
    ];
    
    // protected $connection = 'sqlsrv';
    protected $connection = 'sqlsrv_bill';
    protected $hidden = [];
}
