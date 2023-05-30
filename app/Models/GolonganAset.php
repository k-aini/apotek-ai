<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GolonganAset extends Model
{
    use HasFactory;
    protected $table = 'barang_golongan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',

        'kat_id',
    ];

    protected $hidden = [];

    public function kategori()
    {
        return $this->hasOne('App\Models\BarangKategori', 'id', 'kat_id');
    }
}
