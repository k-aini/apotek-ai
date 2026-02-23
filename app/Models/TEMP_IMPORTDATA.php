<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TEMP_IMPORTDATA extends Model
{
    use HasFactory;
    protected $table = 'TEMP_IMPORTDATA';
    public $timestamps = false;
    protected $primaryKey = 'TEMP_ID';
    protected $fillable = [
        'TEMP_STUD',
        'TEMP_STUDL',
        'TEMP_TGL_LAHIR',
        'TEMP_NAMA',
        'TEMP_RM',
        'TEMP_STUDD',
        'TEMP_TGL_STUD',
        'TEMP_MODALI',
        'TEMP_LASTMODIF',
        'TEMP_TRANS',
        'TEMP_NOMER',
        'TEMP_BC',
        'TEMP_TTD',
        'TEMP_TGL_AMBIL',
        'TEMP_AN',
         
        'MADE_BY',
        'MADE_AT',
    ];

    protected $hidden = [];
}
