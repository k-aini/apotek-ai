<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisAset extends Model
{
    use HasFactory;
    protected $table = 'barang_jenis';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'nama',
        'kat_id',
        'gol_id',
    ];

    protected $hidden = [];

    public function golongan()
    {
        return $this->hasOne('App\Models\GolonganAset', 'id', 'gol_id');
    }
    
    public function kategori()
    {
        return $this->hasOne('App\Models\KategoriAset', 'id', 'kat_id');
    }
}
