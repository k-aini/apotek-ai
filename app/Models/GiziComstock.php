<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziComstock extends Model
{
    use HasFactory;
    protected $table = 'GiziComstock';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kd_pasien'
        ,'kd_asal'
        ,'pasien'
        ,'jenis_kelamin'
        ,'tgl_lahir'
        ,'tgl_permintaan'
        ,'ruang_id'
        ,'bentuk_diet'
        ,'jenis_diet'
        ,'waktu_makan'
        ,'detail'
        ,'sisa_pokok'
        ,'sisa_hewani'
        ,'sisa_nabati'
        ,'sisa_sayur'
        ,'sisa_susu'
        ,'sisa_mpasi'
        ,'rata_rata'
        ,'comstock_by'
        ,'created_at'
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
    ];

    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
