<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziBeritaMusnah extends Model
{
    use HasFactory;

    protected $table = 'GiziBeritaMusnah'; 
    protected $primaryKey = 'id';
    protected $fillable = [
        'id'
       ,'no_berita'
        ,'koor_dapur'
        ,'manager_pen'
        ,'pj_unit'
        ,'tgl_berita'
        ,'validasi'
        ,'validasi_by'
        ,'tgl_validasi'
        ,'tgl_cetak'
        ,'created_at' 
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
        ,'keterangan'
        

        
    ];

    protected $hidden = [];

    public function musnahDetail()
    {
        return $this->hasOne('App\Models\GiziBahanMusnah', 'no_berita', 'no_berita');
    }
 
  
    

}
