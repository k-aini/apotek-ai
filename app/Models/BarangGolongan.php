<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangGolongan extends Model
{
    use HasFactory;
    protected $table = 'barang_golongan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'user_input',
        'user_edit',
        'kat_id',
        'created_unit',
    ];

    protected $hidden = [];
    public function unit()
    {
        return $this->belongsTo('App\Models\BarangUnit', 'created_unit', 'id');
    }
}
