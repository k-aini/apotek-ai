<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziTester extends Model
{
    use HasFactory;
    protected $table = 'GiziTester';
    protected $primaryKey = 'id';
    protected $fillable = [
        'gizimenu_id'
      ,'nama_menu'
      ,'tanggal'
      ,'unit'
      ,'boga'
      ,'penilaian'
      ,'keterangan'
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
}
