<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenKering extends Model
{
    use HasFactory;
    protected $table = 'linenKering';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_kering'
        ,'jam_mulai'
        ,'jam_selesai'
      ,'jumlah'
      ,'satuan'
      ,'mesin_id'
      ,'tgl_kering'
      ,'pic'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function mesin()
    {
        return $this->hasOne('App\Models\LinenMesin', 'id', 'mesin_id');
    }
    
}
