<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Prosesdicom extends Model
{
    use HasFactory;
    protected $table = 'dicomImage';
    protected $primaryKey = 'dicoId';
    protected $fillable = [
        'dicoStuId',
        'dicoInstId',
        'dicoSerId',
        'dicoPasId',
        'dicoPasNm',
        'dicoPasTglLahir',
        'dicoPasTglStudy',
        'dicoStudyNm',
        'dicoJpeg',
        'dicoImage',
        'dicoSerCount',
        'is_complete',
        
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    protected $hidden = [];
}
