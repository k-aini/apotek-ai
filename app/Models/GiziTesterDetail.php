<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziTesterDetail extends Model
{
    use HasFactory;
    protected $table = 'GiziTesterDetail';
    protected $primaryKey = 'id';
    protected $fillable = [
        'GiziTester_id'
      ,'tester_nama'
      ,'penilaian'
      ,'pegawai_id'
      ,'note'
      ,'tgl_tester'
      ,'nama_menu'
      ,'created_by'
      ,'created_at'
      ,'updated_by'
      ,'updated_at'
    ];

    protected $hidden = [];

    public function menu()
    {
        return $this->hasOne('App\Models\GiziMenu', 'id', 'gizimenu_id');
    }

    public function tester()
    {
        return $this->hasOne('App\Models\Pegawai', 'id', 'pegawai_id');
    }
    public function boga()
    {
        return $this->hasOne('App\Models\GiziTester', 'id', 'GiziTester_id');
    }
}
