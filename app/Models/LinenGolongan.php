<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenGolongan extends Model
{
    use HasFactory;
    protected $table = 'linenGolongan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_gol',
        'created_at', 
        'updated_at',
        'created_by',
        'updated_by'

    ];

    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
    
}
