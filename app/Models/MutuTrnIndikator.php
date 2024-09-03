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
        'indikator_unit_id',
        'keterangan', 
        'num', 
        'denum',
        'hasil',
        'status', 
        'user_id', 
        'standar', 
        'kirim',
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
    public function indikatorUnit()
    {
        return $this->hasOne('App\Models\MutuIndikatorUnit', 'id', 'indikator_unit_id');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }
}
