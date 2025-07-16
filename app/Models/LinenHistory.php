<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenHistory extends Model
{
    use HasFactory;
    protected $table = 'linenHistory';
    protected $primaryKey = 'id';
    protected $fillable = [
        'no_history'
      ,'jenis_id'
      ,'jenis_sub_id'
      ,'unit_tujuan_id'
      ,'unit_asal_id'
      ,'ukuran'
      ,'qty'
      ,'pic'
      ,'tgl_serah'
      ,'approval'
      ,'approval_by'
      ,'aproval_at'
      ,'status'
      ,'pinjam'
      ,'keterangan'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
      ,'jenis_cuci'
      ,'kembali'
    ];

    protected $hidden = [];

    public function jenisSub()
    {
        return $this->hasOne('App\Models\LinenJenisSub', 'id', 'jenis_sub_id');
    }
    
    public function jenis()
    {
        return $this->hasOne('App\Models\LinenJenis', 'id', 'jenis_id');
    }

    public function unitTujuan()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_tujuan_id');
    }

    public function unitAsal()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_asal_id');
    }
}
