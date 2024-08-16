<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutuTrnIndikator extends Model
{
    use HasFactory;
    protected $table = 'mutuTrnIndikator';
    protected $primaryKey = 'id';
    protected $fillable = [ 
        'indikator_id', 
        'tgl_tran', 
        'keterangan', 
        'num', 
        'denum', 
        'user_id', 
        'standar', 
        'created_at', 
        'updated_at', 
        'created_by', 
        'updated_by'

        
    ];

    protected $hidden = [];

    public function indikator()
    {
        return $this->hasOne('App\Models\MutuIndikator', 'id', 'indikator_id');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }
}
