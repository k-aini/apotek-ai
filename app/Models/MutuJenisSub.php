<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutuJenisSub extends Model
{
    use HasFactory;
    protected $table = 'mutuJenisSub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'jenis_id'
        ,'jenis_nama_sub'
        ,'keterangan'
        ,'aktif'
        ,'created_at'
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\MutuJenis', 'id', 'jenis_id');
    }
}
