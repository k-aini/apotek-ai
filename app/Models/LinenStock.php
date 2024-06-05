<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenStock extends Model
{
    use HasFactory;
    protected $table = 'linenStock';
    protected $primaryKey = 'id';
    protected $fillable = [
        'jenis_sub_id'
      ,'jenis_id'
      ,'nama'
      ,'stock'
      ,'ukuran'
      ,'stock_masuk'
      ,'stock_rusak'
      ,'stock_blmValidasi'
      ,'golongan_id'
      ,'satuan'
      ,'harga'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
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
}
