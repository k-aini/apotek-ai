<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiTindakanSub extends Model
{
    use HasFactory;
    protected $table = 'ppiTindakanSub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tindakan_id'
        ,'tindakan_nama_sub'
        ,'jenis_id'
        ,'jenis_id_sub'
        ,'keterangan'
        ,'aktif'
        ,'created_at'
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
    ];

    protected $hidden = [];

    
    function jenis()
    {
        return $this->hasOne('App\Models\PpiJenis', 'id', 'jenis_id');
    }
    function jenisSub()
    {
        return $this->belongsTo('App\Models\PpiJenisSub', 'id', 'jenis_id_sub');
    }
    function tindakan()
    {
        return $this->belongsTo('App\Models\PpiTindakan', 'id', 'tindakan_id');
    }
}
