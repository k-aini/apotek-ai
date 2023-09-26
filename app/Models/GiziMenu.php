<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziMenu extends Model
{
    use HasFactory;
    protected $table = 'gizimenu';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode',
        'nama',
        'qty',
        'satuan_id',
        'stat',
        'created_by',
        'updated_by'
    ];

    protected $hidden = [];

    public function satuan_nama()
    {
        return $this->hasOne('App\Models\BarangSatuan', 'id', 'satuan_id');
    }
}
